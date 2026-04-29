<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:login');

    Route::middleware(['auth:api'])->group(function (): void {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);

        Route::apiResource('clients', ClientController::class)->except(['destroy']);
        Route::apiResource('books', BookController::class)->except(['destroy']);
        Route::delete('clients/{client}', [ClientController::class, 'destroy'])->middleware('role:ADMIN');
        Route::delete('books/{book}', [BookController::class, 'destroy'])->middleware('role:ADMIN');
        Route::get('sales', [SaleController::class, 'index']);
        Route::post('sales', [SaleController::class, 'store']);
        Route::get('sales/{sale}', [SaleController::class, 'show']);
        Route::get('reports/sales', [ReportController::class, 'index']);
        Route::get('reports/sales/daily', [ReportController::class, 'daily']);
        Route::get('reports/sales/monthly', [ReportController::class, 'monthly']);
        Route::get('reports/sales/yearly', [ReportController::class, 'yearly']);

        Route::middleware('role:ADMIN')->group(function (): void {
            Route::apiResource('users', UserController::class);
        });
    });
});
