<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Mostrar la pantalla principal con el árbol de categorías
    public function index()
    {
        // Traemos solo las principales (padres) e incluimos a sus hijas
        $categorias = Category::whereNull('parent_id')->with('subcategorias')->get();
        // También mandamos todas las principales para el menú desplegable de "Crear Subcategoría"
        $padres = Category::whereNull('parent_id')->get();
        
        return view('categorias.index', compact('categorias', 'padres'));
    }

    // Guardar una categoría nueva
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            // parent_id puede estar vacío (si es categoría principal) o debe existir
            'parent_id' => 'nullable|exists:categories,id' 
        ]);

        Category::create($request->all());

        return redirect()->route('categorias.index')->with('success', '¡Categoría añadida al catálogo!');
    }

    // Mostrar la pantalla de edición
    public function edit($id)
    {
        $categoria = Category::findOrFail($id);
        // Traemos los posibles padres, pero excluimos a esta misma categoría
        // para evitar que por accidente se ponga como hija de sí misma.
        $padres = Category::whereNull('parent_id')->where('id', '!=', $id)->get();
        
        return view('categorias.edit', compact('categoria', 'padres'));
    }

    // Guardar los cambios en la base de datos
    public function update(Request $request, $id)
    {
        $categoria = Category::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        $categoria->update($request->all());

        return redirect()->route('categorias.index')->with('success', '¡Categoría actualizada correctamente!');
    }

    // Borrar una categoría
    public function destroy($id)
    {
        $categoria = Category::findOrFail($id);
        
        // ¡Magia de Laravel! Si borras una categoría padre, el 'cascade' de la base 
        // de datos borrará automáticamente todas sus subcategorías.
        $categoria->delete();

        return redirect()->route('categorias.index')->with('success', 'Categoría eliminada correctamente.');
    }
}
