<?php

use App\Http\Controllers\Api\PublicContentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/media/{path}', [PublicContentController::class, 'media'])
    ->where('path', '.*')
    ->name('media.serve');

Route::get('/sitemap.xml', static function () {
    $baseUrl = rtrim((string) config('app.url', 'https://lbhpunggawa.sistemdata.id'), '/');
    $lastmod = now()->toAtomString();
    try {
        $latestArticle = \App\Models\Article::max('updated_at');
        if ($latestArticle) {
            $lastmod = \Illuminate\Support\Carbon::parse($latestArticle)->toAtomString();
        }
    } catch (\Throwable) {
        // fallback to current timestamp if DB not yet migrated
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n"
        . "  <url>\n"
        . "    <loc>{$baseUrl}/</loc>\n"
        . "    <lastmod>{$lastmod}</lastmod>\n"
        . "    <changefreq>weekly</changefreq>\n"
        . "    <priority>1.0</priority>\n"
        . "  </url>\n"
        . '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
});

$serveSpa = static function (Request $request) {
    if ($request->is('api') || $request->is('api/*')) {
        return response()->json(['message' => 'Endpoint not found.'], 404);
    }

    $spaIndex = public_path('spa/index.html');
    if (is_file($spaIndex)) {
        return response()->file($spaIndex, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    return view('welcome');
};

Route::get('/', $serveSpa);
Route::fallback($serveSpa);
