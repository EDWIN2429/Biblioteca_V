<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\LoanController;
use App\Http\Controllers\Api\LoanDetailController;
use App\Http\Controllers\Api\StatisticsController;
use App\Http\Controllers\Api\UserController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('users', UserController::class);
    Route::apiResource('books', BookController::class);
    Route::apiResource('loans', LoanController::class);
    Route::apiResource('loan-details', LoanDetailController::class);

    // Rutas de estadísticas
    Route::prefix('statistics')->group(function () {
        Route::get('/active-loans', [StatisticsController::class, 'getActiveLoans']);
        Route::get('/top-books', [StatisticsController::class, 'getTopBooks']);
        Route::get('/top-users', [StatisticsController::class, 'getTopUsers']);
        Route::get('/overdue-loans', [StatisticsController::class, 'getOverdueLoans']);
    });
});
