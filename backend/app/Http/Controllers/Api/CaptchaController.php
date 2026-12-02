<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CaptchaController extends Controller
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    public function generate(): JsonResponse
    {
        $chars = self::ALPHABET;
        $maxIndex = strlen($chars) - 1;
        $code = '';

        for ($i = 0; $i < 5; $i++) {
            $code .= $chars[random_int(0, $maxIndex)];
        }

        $captchaId = Str::uuid()->toString();
        Cache::put("captcha:{$captchaId}", hash('sha256', $code), now()->addMinutes(5));

        return response()->json([
            'captcha_id' => $captchaId,
            'image' => 'data:image/svg+xml;base64,' . base64_encode($this->renderSvg($code)),
            'expires_in' => 300,
        ]);
    }

    public static function verifyAndConsume(string $captchaId, string $inputCode): bool
    {
        $storedHash = Cache::pull("captcha:{$captchaId}");
        if (! is_string($storedHash) || $storedHash === '') {
            return false;
        }

        $normalized = strtoupper(trim($inputCode));
        if ($normalized === '') {
            return false;
        }

        return hash_equals($storedHash, hash('sha256', $normalized));
    }

    private function renderSvg(string $code): string
    {
        $width = 176;
        $height = 52;
        $elements = [];

        // Subtle interference lines
        $lineColors = ['#d97706', '#475569', '#94a3b8'];
        for ($i = 0; $i < 4; $i++) {
            $x1 = random_int(0, 30);
            $y1 = random_int(6, $height - 6);
            $x2 = random_int($width - 30, $width);
            $y2 = random_int(6, $height - 6);
            $cx = random_int(50, $width - 50);
            $cy = random_int(4, $height - 4);
            $color = $lineColors[$i % count($lineColors)];
            $elements[] = sprintf(
                '<path d="M %d %d Q %d %d %d %d" stroke="%s" stroke-width="1.3" fill="none" opacity="0.45"/>',
                $x1, $y1, $cx, $cy, $x2, $y2, $color
            );
        }

        // Noise dots
        for ($i = 0; $i < 24; $i++) {
            $cx = random_int(4, $width - 4);
            $cy = random_int(4, $height - 4);
            $r = random_int(1, 2);
            $elements[] = sprintf(
                '<circle cx="%d" cy="%d" r="%d" fill="#cbd5e1" opacity="0.28"/>',
                $cx, $cy, $r
            );
        }

        // Distorted alphanumeric characters
        $textColors = ['#fbbf24', '#f8fafc', '#fcd34d', '#e2e8f0'];
        $len = strlen($code);
        for ($i = 0; $i < $len; $i++) {
            $ch = htmlspecialchars($code[$i], ENT_QUOTES, 'UTF-8');
            $x = 22 + ($i * 30) + random_int(-3, 3);
            $y = 34 + random_int(-4, 4);
            $angle = random_int(-16, 16);
            $size = random_int(23, 27);
            $fill = $textColors[random_int(0, count($textColors) - 1)];
            $elements[] = sprintf(
                '<text x="%d" y="%d" fill="%s" font-family="monospace, sans-serif" font-size="%d" font-weight="700" transform="rotate(%d %d %d)">%s</text>',
                $x, $y, $fill, $size, $angle, $x, $y, $ch
            );
        }

        $body = implode('', $elements);

        return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $width . '" height="' . $height . '" viewBox="0 0 ' . $width . ' ' . $height . '">'
            . '<rect width="100%" height="100%" rx="10" fill="#0f172a"/>'
            . $body
            . '</svg>';
    }
}
