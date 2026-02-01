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

    /*
    |--------------------------------------------------------------------------
    | Authentication (API)
    |--------------------------------------------------------------------------
    */
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    /*
    |--------------------------------------------------------------------------
    | Protected Routes (Token Only)
    |--------------------------------------------------------------------------
    */
    Route::middleware(CheckTokenPermission::class)->group(function () {

        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('user', [AuthController::class, 'user']);

        /*
        |----------------------------------------------------------------------
        | Dashboard (Admin)
        |----------------------------------------------------------------------
        */
        Route::prefix('dashboard')->group(function () {

            Route::apiResource('users', UserController::class);
            Route::apiResource('categories', CategoryController::class);
            Route::apiResource('products', ProductController::class);
            Route::apiResource('orders', OrderController::class);

        });
    });

    /*
    |----------------------------------------------------------------------
    | Public Interface (Frontend / Mobile)
    |----------------------------------------------------------------------
    */
    Route::prefix('interface')->group(function () {

        Route::get('categories', [InterfaceController::class, 'categories']);
        Route::get('categories/{id}', [InterfaceController::class, 'showCategory']);
        Route::get('categories/{id}/products', [InterfaceController::class, 'categoryProducts']);

        Route::get('products', [InterfaceController::class, 'products']);
        Route::get('products/{id}', [InterfaceController::class, 'showProduct']);

        Route::post('orders', [InterfaceController::class, 'storeOrder']);
        Route::get('orders', [InterfaceController::class, 'orders']);
        Route::get('orders/{id}', [InterfaceController::class, 'showOrder']);
    });

});
