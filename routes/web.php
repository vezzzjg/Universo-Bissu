<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('productos', ProductController::class);
Route::post('/productos/imagen/{id}/cover', [ProductController::class, 'setCover'])->name('productos.setCover');
Route::resource('productos', ProductController::class);
Route::resource('categorias', CategoryController::class)->except(['create', 'show']);
