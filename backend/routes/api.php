<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CaptchaController;
use App\Http\Controllers\Api\CaseController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\PublicContentController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

// Public endpoints
Route::get('/captcha', [CaptchaController::class, 'generate'])->middleware('throttle:30,1');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/public/articles', [PublicContentController::class, 'articles']);
Route::get('/public/teams', [PublicContentController::class, 'teams']);
Route::get('/public/gallery', [PublicContentController::class, 'gallery']);

// Authenticated endpoints
Route::middleware('auth.api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Tasks
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle']);
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);

    // Cases
    Route::get('/cases', [CaseController::class, 'index']);
    Route::post('/cases', [CaseController::class, 'store']);
    Route::patch('/cases/{legalCase}/status', [CaseController::class, 'updateStatus']);
    Route::post('/cases/{legalCase}/timeline', [CaseController::class, 'addTimeline']);
    Route::delete('/cases/{legalCase}', [CaseController::class, 'destroy']);

    // Documents
    Route::get('/documents', [DocumentController::class, 'index']);
    Route::post('/documents/upload', [DocumentController::class, 'upload']);
    Route::get('/documents/{document}/download', [DocumentController::class, 'download']);
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy']);

    // Admin-only Master Data & CMS
    Route::middleware('role.admin')->group(function () {
        Route::post('/users', [AdminController::class, 'storeUser']);
        Route::put('/users/{user}', [AdminController::class, 'updateUser']);
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser']);

        Route::post('/courts', [AdminController::class, 'storeCourt']);
        Route::put('/courts/{court}', [AdminController::class, 'updateCourt']);
        Route::delete('/courts/{court}', [AdminController::class, 'destroyCourt']);

        Route::post('/content/teams', [AdminController::class, 'storeTeam']);
        Route::put('/content/teams/{team}', [AdminController::class, 'updateTeam']);
        Route::delete('/content/teams/{team}', [AdminController::class, 'destroyTeam']);

        Route::post('/content/gallery', [AdminController::class, 'storeGallery']);
        Route::delete('/content/gallery/{gallery}', [AdminController::class, 'destroyGallery']);

        Route::post('/content/articles', [AdminController::class, 'storeArticle']);
        Route::put('/content/articles/{article}', [AdminController::class, 'updateArticle']);
        Route::delete('/content/articles/{article}', [AdminController::class, 'destroyArticle']);
    });
});
