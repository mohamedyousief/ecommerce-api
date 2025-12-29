<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::delete('/account', [AuthController::class, 'deleteAccount']);

    // Cart routes
    Route::post('/cart', [CartController::class, 'addToCart']);
    Route::get('/cart', [CartController::class, 'viewCart']);
});

// Category routes (public)
Route::apiResource('categories', CategoryController::class);

// Product routes (public)
// Custom routes must be defined BEFORE resource routes
Route::get('/products/filter/category', [ProductController::class, 'filterByCategory']);
Route::get('/products/search', [ProductController::class, 'search']);
Route::apiResource('products', ProductController::class);

