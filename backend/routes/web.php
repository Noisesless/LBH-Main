<?php

use App\Http\Controllers\Api\PublicContentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/media/{path}', [PublicContentController::class, 'media'])
    ->where('path', '.*')
    ->name('media.serve');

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
