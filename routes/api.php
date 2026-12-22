<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DatasetController;
use App\Http\Controllers\Api\V1\OpdController;
use App\Http\Controllers\Api\V1\ThemeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->middleware('throttle:api')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:login');

    Route::get('/themes', [ThemeController::class, 'index']);
    Route::get('/opds', [OpdController::class, 'index']);
    Route::get('/datasets', [DatasetController::class, 'index']);
    Route::get('/datasets/template/csv', [DatasetController::class, 'downloadTemplate']);
    Route::get('/datasets/{slug}', [DatasetController::class, 'show']);
    Route::get('/datasets/{slug}/export/csv', [DatasetController::class, 'exportCsv']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/datasets', [DatasetController::class, 'store']);
    });
});
