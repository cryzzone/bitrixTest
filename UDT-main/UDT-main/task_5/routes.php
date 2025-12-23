<?php

// Код для Laravel проекта. Не запускать отдельно.
if (!class_exists('Illuminate\Support\Facades\Route')) {
    exit('Этот файл предназначен для Laravel проекта');
}

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);