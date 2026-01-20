<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;




//AuthController
Route::controller(AuthController::class)->group(function () {

    Route::post('/register', 'register');
    Route::post('/login', 'login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', 'logout');
        Route::get('/profile', 'profile');
    });
});


 //ProductController
Route::controller(ProductController::class)->group(function () {
    Route::get('/products', 'index');
    Route::get('/products/{product}', 'show');
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/products', 'store');
        Route::post('/products/{product}', 'update');
        Route::delete('/products/{product}', 'destroy');
    });
});

    // CategoryController
Route::controller(CategoryController::class)->group(function () {
    Route::get('/categories', 'index');
    Route::get('/categories/{category}', 'show');
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/categories', 'store');
        Route::post('/categories/{category}', 'update');
        Route::delete('/categories/{category}', 'destroy');
    });
});

