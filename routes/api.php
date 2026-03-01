<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\InterfaceController;
use App\Http\Middleware\CheckTokenPermission;

Route::prefix('v1')->group(function () {

    // ✅ تعطيل CSRF باستخدام withoutMiddleware مباشرة
    Route::withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
    });

    // المسارات المحمية
    Route::middleware(CheckTokenPermission::class)->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('user', [AuthController::class, 'user']);

        Route::prefix('dashboard')->group(function () {
            Route::apiResource('users', UserController::class);
            Route::apiResource('categories', CategoryController::class);
            Route::apiResource('products', ProductController::class);
            Route::apiResource('orders', OrderController::class);
        });
    });

    // مسارات الواجهة العامة
    Route::prefix('interface')->group(function () {
        Route::get('categories', [InterfaceController::class, 'categories']);
        Route::get('categories/{id}', [InterfaceController::class, 'showCategory']);
        Route::get('categories/{id}/products', [InterfaceController::class, 'categoryProducts']);
        Route::get('products', [InterfaceController::class, 'products']);
        Route::get('products/{id}', [InterfaceController::class, 'showProduct']);
        Route::post('orders', [InterfaceController::class, 'storeOrder'])->middleware('auth:sanctum');
        Route::get('orders', [InterfaceController::class, 'orders'])->middleware('auth:sanctum');
        Route::get('orders/{id}', [InterfaceController::class, 'showOrder'])->middleware('auth:sanctum');
    });
});