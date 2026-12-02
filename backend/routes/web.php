<?php

use App\Http\Controllers\Api\PublicContentController;
use Illuminate\Support\Facades\Route;

Route::get('/media/{path}', [PublicContentController::class, 'media'])
    ->where('path', '.*')
    ->name('media.serve');

$serveSpa = static function () {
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
