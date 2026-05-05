<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// 1. LA VITRINA PÚBLICA (Cualquiera puede verla)
Route::get('/', [PublicController::class, 'index'])->name('home');

// 2. EL CENTRO DE MANDO (Requiere iniciar sesión)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. MÓDULOS DE ADMINISTRACIÓN (Protegidos por el candado "auth")
Route::middleware('auth')->group(function () {
    
    // Rutas de Inventario y Categorías (Resource crea los apodos .index, .create automáticamente)
    Route::post('/productos/{id}/toggle-estrella', [ProductController::class, 'toggleEstrella'])->name('productos.toggleEstrella');
    Route::resource('productos', ProductController::class);
    Route::resource('categorias', CategoryController::class);

    // Rutas de Clientes
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::post('/usuarios/{id}/rol', [UserController::class, 'toggleRol'])->name('usuarios.toggleRol');

    // Rutas del Perfil de Usuario (Instaladas por Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Carga las rutas internas de Login/Registro de Breeze
require __DIR__.'/auth.php';
