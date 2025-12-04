<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TodoExportController;
use App\Http\Controllers\ChartController;

Route::get('/health', function () {
    return ['status' => 'ok'];
});

Route::post('/todos', [TodoController::class, 'store']);

Route::get('/todos/export', [TodoExportController::class, 'export']);


Route::get('/chart', [ChartController::class, 'index']);