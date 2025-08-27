<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OlaController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ola', [OlaController::class, 'index']);

Route::get('/produtos/criar', [ProductController::class, 'create']);
Route::get('/produtos', [ProductController::class, 'index']);

