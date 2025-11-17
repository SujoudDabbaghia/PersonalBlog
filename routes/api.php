<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\PostApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\CommentApiController;
use App\Http\Controllers\Api\CategoryApiController;

/**
 * *   Auth Routes
 */
Route::post('login', [AuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthApiController::class, 'logout']);
    Route::post('logout-all', [AuthApiController::class, 'logoutAll']);
});

/**
 * * Users Routes
 */
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('users', [UserApiController::class, 'index']);
    Route::get('users/{id}', [UserApiController::class, 'show']);
    Route::delete('users/{id}', [UserApiController::class, 'destroy']);
});

/**
 * * Posts Routes
 */
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('posts', [PostApiController::class, 'index']);
    Route::post('posts', [PostApiController::class, 'store']);
    Route::put('posts/{post}', [PostApiController::class, 'update']);
    Route::delete('posts/{post}', [PostApiController::class, 'destroy']);
});

/**
 * * Categoriess Routes
 */
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('categories', [CategoryApiController::class, 'index']);
    Route::post('categories', [CategoryApiController::class, 'store']);
    Route::put('categories/{category}', [CategoryApiController::class, 'update']);
    Route::delete('categories/{category}', [CategoryApiController::class, 'destroy']);
});

/**
 * * Comments Routes
 */
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('comments', [CommentApiController::class, 'index']);
    Route::get('comments/pending', [CommentApiController::class, 'pending']);
    Route::post('comments', [CommentApiController::class, 'store']);
    Route::put('comments/{id}', [CommentApiController::class, 'update']);
    Route::delete('comments/{id}', [CommentApiController::class, 'destroy']);
    Route::patch('comments/{id}/approve', [CommentApiController::class, 'approve']);
});

