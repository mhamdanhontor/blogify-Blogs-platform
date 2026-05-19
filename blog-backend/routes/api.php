<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\UserAuthController;

/* PUBLIC LOGIN */
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::apiResource('posts', PostController::class);
Route::post('/register', [UserAuthController::class, 'register']);
Route::post('/login', [UserAuthController::class, 'login']);

/* PROTECTED ROUTES */
/*Route::middleware('admin')->group(function () {
    Route::apiResource('posts', PostController::class);
});
*/