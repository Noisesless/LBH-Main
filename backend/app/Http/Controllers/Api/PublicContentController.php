<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\Team;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicContentController extends Controller
{
    public function articles(): JsonResponse
    {
        $articles = Article::orderByDesc('published_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Article $a) => [
                'id' => $a->id,
                'category' => $a->category,
                'title' => $a->title,
                'content' => $a->content,
                'image' => $a->image,
                'created_at' => $a->published_at ?? $a->created_at?->format('Y-m-d'),
            ]);

        return response()->json(['articles' => $articles]);
    }

    public function teams(): JsonResponse
    {
        $teams = Team::orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'position', 'region', 'image']);

        return response()->json(['teams' => $teams]);
    }

    public function gallery(): JsonResponse
    {
        $gallery = Gallery::orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'image', 'caption', 'css_class']);

        return response()->json(['gallery' => $gallery]);
    }

    public function media(string $path): BinaryFileResponse
    {
        $clean = ltrim(str_replace('\\', '/', $path), '/');
        if ($clean === '' || str_contains($clean, '..')) {
            abort(404);
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($clean)) {
            abort(404);
        }

        $base = realpath($disk->path(''));
        $target = realpath($disk->path($clean));
        if (! $base || ! $target || ! str_starts_with($target, rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR)) {
            abort(403);
        }

        return response()->file($target);
    }
}
