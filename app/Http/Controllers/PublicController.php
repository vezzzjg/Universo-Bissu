<?php

namespace App\Http\Controllers;

use App\Models\Product; // Asegúrate de que este es el nombre exacto de tu archivo en Models
use App\Models\Category;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        // 1. Jalamos las categorías para el menú (Solo las principales)
        $categorias = Category::whereNull('parent_id')
            ->with('subcategorias')
            ->get();

        // 2. Jalamos los productos filtrados
        // Unimos los filtros y el ordenamiento en una sola consulta
        $productos = Product::has('variantes') // Solo productos con variantes
            ->has('categoria')               // Solo productos con categoría
            ->with(['categoria', 'variantes.imagenes']) // Eager loading para rendimiento
            ->latest()                       // Ordenar por los más nuevos
            ->get();

        // 3. Enviamos a la vista
        return view('welcome', compact('categorias', 'productos'));
    }
}