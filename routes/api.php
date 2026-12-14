<?php

use App\Http\Controllers\Api\V1\DatasetController;
use App\Http\Controllers\Api\V1\OpdController;
use App\Http\Controllers\Api\V1\ThemeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::get('/themes', [ThemeController::class, 'index']);
    Route::get('/opds', [OpdController::class, 'index']);
    Route::get('/datasets', [DatasetController::class, 'index']);
    Route::get('/datasets/{slug}', [DatasetController::class, 'show']);
    Route::get('/datasets/{slug}/export/csv', [DatasetController::class, 'exportCsv']);
});
