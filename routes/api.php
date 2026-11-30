
<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Simple health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
    ]);
});

// Health check endpoint untuk verifikasi ekstensi PHP
Route::get('/health/extensions', function () {
    $extensions = [
        'gd' => extension_loaded('gd'),
        'exif' => extension_loaded('exif'),
        'webp_support' => function_exists('imagewebp'),
        'jpeg_support' => function_exists('imagecreatefromjpeg'),
        'png_support' => function_exists('imagecreatefrompng'),
    ];
    
    return response()->json([
        'php_version' => PHP_VERSION,
        'extensions' => $extensions,
        'all_ok' => !in_array(false, $extensions, true),
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [ProfileController::class, 'updateProfile']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
