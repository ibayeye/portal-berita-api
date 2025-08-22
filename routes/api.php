<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

Route::get('/test', function () {
    return response()->json(['message' => 'API route works!']);
});
Route::post('/test-upload', function (Request $request) {
    if (!$request->hasFile('image')) {
        return response()->json(['error' => 'No image uploaded'], 400);
    }

    $file = $request->file('image');

    try {
        $uploadResult = Cloudinary::uploadApi()->upload(
            $file->getRealPath(),
            ['folder' => 'test-uploads']
        );

        return response()->json([
            'message' => 'Upload berhasil',
            'url' => $uploadResult['secure_url'] ?? null,
            'public_id' => $uploadResult['public_id'] ?? null,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/profile', [AuthController::class, 'update']);
    Route::delete('/profile', [AuthController::class, 'delete']);
    Route::post('/user/{id}/restore', [AuthController::class, 'restore']);

    Route::post('/post', [PostController::class, 'create']);
});

Route::get('/user', [AuthController::class, 'getUser']);
Route::get('/users', [AuthController::class, 'getAllUser']);
Route::post('/register', [AuthController::class, 'store']);
Route::post('/login', [AuthController::class, 'login']);
