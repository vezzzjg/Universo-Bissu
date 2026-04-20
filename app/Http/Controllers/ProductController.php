<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
        // Usamos 'with' para traer los productos y sus imágenes al mismo tiempo. 
        // Esto se llama "Eager Loading" y hace que tu página cargue rapidísimo.
        $productos = Product::with('imagenes')->get();

        return view('productos.index', compact('productos'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Traemos las categorías principales (parent_id es null) junto con sus hijas
        $categorias = Category::whereNull('parent_id')->with('subcategorias')->get();
        return view('productos.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validación estricta (AQUÍ AGREGAMOS LA CATEGORÍA)
        $request->validate([
            'category_id' => 'required|exists:categories,id', // <-- NUEVO: Verifica que la categoría exista
            'nombre' => 'required|string|max:255',
            'variantes' => 'required|array|min:1',
            'variantes.*.color_nombre' => 'required|string',
            'variantes.*.precio_normal' => 'required|numeric|min:0',
            'variantes.*.stock' => 'required|integer|min:0',
            'variantes.*.imagenes.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        // Usamos una Transacción para asegurar que todo se guarde o nada se guarde
        DB::transaction(function () use ($request) {
            
            // 2. Crear el Producto General (AQUÍ GUARDAMOS LA CATEGORÍA)
            $producto = Product::create([
                'category_id' => $request->category_id, // <-- NUEVO: Guarda el ID de la categoría
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'acerca_de' => $request->acerca_de,
                'es_estrella' => $request->has('es_estrella') ? true : false,
            ]);

            // 3. Recorrer cada Variante (Color/Tono) que el admin agregó
            foreach ($request->variantes as $indexVariante => $datosVariante) {
                
                $variante = ProductVariant::create([
                    'product_id' => $producto->id,
                    'color_nombre' => $datosVariante['color_nombre'],
                    'precio_normal' => $datosVariante['precio_normal'],
                    'precio_descuento' => $datosVariante['precio_descuento'],
                    'stock' => $datosVariante['stock'],
                ]);

                // 4. Guardar las imágenes de ESTA variante específica
                if (isset($datosVariante['imagenes'])) {
                    foreach ($datosVariante['imagenes'] as $indexFoto => $foto) {
                        $ruta = $foto->store('productos', 'public');
                        
                        ProductImage::create([
                            'product_variant_id' => $variante->id, 
                            'ruta' => $ruta,
                            'es_portada' => ($indexFoto === 0) 
                        ]);
                    }
                }
            }
        });

        return redirect()->route('productos.index')->with('success', '¡El producto y todos sus tonos se guardaron correctamente!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $producto = Product::with('imagenes')->findOrFail($id);
        return view('productos.edit', compact('producto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $producto = Product::findOrFail($id);

            $request->validate([
            'nombre' => 'required|string',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'nuevas_imagenes.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

    // Actualizamos los datos básicos
    $producto->update($request->only(['nombre', 'descripcion', 'acerca_de', 'precio', 'stock']));

    // Si el admin subió fotos nuevas, las añadimos a la galería existente
    if ($request->hasFile('nuevas_imagenes')) {
        foreach ($request->file('nuevas_imagenes') as $foto) {
            $ruta = $foto->store('productos', 'public');
            ProductImage::create([
                'product_id' => $producto->id,
                'ruta' => $ruta,
                'es_portada' => false // Las nuevas no quitan la portada actual
                ]);
            }
        }

        return redirect()->route('productos.index')->with('success', 'Maquillaje actualizado correctamente.');
    }

    public function setCover($imageId)
    {
        $imagen = ProductImage::findOrFail($imageId);
    
        // Quitamos la portada a todas las fotos de este producto
        ProductImage::where('product_id', $imagen->product_id)->update(['es_portada' => false]);
    
        // Se la ponemos a la seleccionada
        $imagen->update(['es_portada' => true]);

        return redirect()->back()->with('success', 'Nueva portada establecida.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $producto = Product::findOrFail($id);

        // 1. Borrar las imágenes físicas del disco duro
        foreach ($producto->imagenes as $imagen) {
            // Verifica si el archivo existe y lo elimina
            if (Storage::disk('public')->exists($imagen->ruta)) {
                Storage::disk('public')->delete($imagen->ruta);
            }
        }

        // 2. Borrar el producto de la base de datos
        // Nota: Gracias a que pusimos 'onDelete cascade' en tu migración, 
        // al borrar el producto, MySQL borrará automáticamente los registros de la tabla product_images.
        $producto->delete();

        // 3. Regresar a la tabla con un mensaje
        return redirect()->route('productos.index')->with('success', 'El producto de maquillaje ha sido eliminado de Universo Bisú.');
    }
}
