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
        // Eager Loading: Traemos los productos, sus imágenes Y su categoría
        // Usamos sortBy para ordenarlos alfabéticamente por el nombre de la categoría
        $productos = Product::with(['imagenes', 'categoria'])
                            ->get()
                            ->sortBy(function($producto) {
                                // Si el producto no tiene categoría (huérfano), lo mandamos al final
                                return $producto->categoria ? $producto->categoria->nombre : 'ZZZ Sin Categoría';
                            });

        // Agrupamos los productos usando el nombre de su categoría
        // Los que no tengan categoría caerán en un grupo llamado "Sin Categoría Asignada"
        $productosAgrupados = $productos->groupBy(function($producto) {
            return $producto->categoria ? $producto->categoria->nombre : 'Sin Categoría Asignada';
        });

        return view('productos.index', compact('productosAgrupados'));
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
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nombre' => 'required|string|max:255',
            'Imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'variantes' => 'required|array|min:1',
        ]);

        DB::transaction(function () use ($request) {
            
            $producto = new Product();
            $producto->category_id = $request->category_id;
            $producto->nombre = $request->nombre;
            $producto->descripcion = $request->descripcion;
            $producto->acerca_de = $request->acerca_de;
            $producto->es_estrella = $request->has('es_estrella') ? 1 : 0;

            // BLINDAJE DOBLE: Forzamos la carga de la imagen
            if ($request->hasFile('Imagen')) {
                $rutaPortada = $request->file('Imagen')->store('productos', 'public');
                $producto->Imagen = $rutaPortada; // Mayúscula
                $producto->imagen = $rutaPortada; // Minúscula (por si MySQL la cambió)
            }

            // Forzamos a que MySQL lo guarde, saltándonos el $fillable
            $producto->save();

            // Guardar variantes...
            foreach ($request->variantes as $indexVariante => $datosVariante) {
                $variante = ProductVariant::create([
                    'product_id' => $producto->id,
                    'color_nombre' => $datosVariante['color_nombre'],
                    'precio_normal' => $datosVariante['precio_normal'],
                    'precio_descuento' => $datosVariante['precio_descuento'],
                    'stock' => $datosVariante['stock'],
                ]);

                if (isset($datosVariante['imagenes'])) {
                    foreach ($datosVariante['imagenes'] as $indexFoto => $foto) {
                        $ruta = $foto->store('productos', 'public');
                        \App\Models\ProductImage::create([
                            'product_id' => $producto->id,
                            'product_variant_id' => $variante->id,
                            'ruta' => $ruta,
                            'es_portada' => ($indexFoto === 0) 
                        ]);
                    }
                }
            }
        });

        return redirect()->route('productos.index')->with('success', '¡Producto guardado con éxito!');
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
        $producto = Product::with(['variantes.imagenes', 'categoria'])->findOrFail($id);
        $categorias = Category::whereNull('parent_id')->with('subcategorias')->get();
        
        return view('productos.edit', compact('producto', 'categorias'));
    }

    // Guarda los cambios del producto, variantes, y AHORA gestiona portadas y borrados
    public function update(Request $request, $id)
    {
        $producto = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nombre' => 'required|string|max:255',
            'Imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'variantes' => 'required|array|min:1',
        ]);

        DB::transaction(function () use ($request, $producto) {
            
            $producto->category_id = $request->category_id;
            $producto->nombre = $request->nombre;
            $producto->descripcion = $request->descripcion;
            $producto->acerca_de = $request->acerca_de;
            $producto->es_estrella = $request->has('es_estrella') ? 1 : 0;

            // BLINDAJE DOBLE: Forzamos la carga de la imagen
            if ($request->hasFile('Imagen')) {
                $rutaPortada = $request->file('Imagen')->store('productos', 'public');
                $producto->Imagen = $rutaPortada; // Mayúscula
                $producto->imagen = $rutaPortada; // Minúscula
            }

            // Forzamos a que MySQL lo guarde, saltándonos el $fillable
            $producto->save();

            // Eliminar imágenes de los tonos...
            if ($request->has('delete_images')) {
                foreach ($request->delete_images as $fotoId) {
                    $foto = \App\Models\ProductImage::find($fotoId);
                    if ($foto) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($foto->ruta);
                        $foto->delete();
                    }
                }
            }

            // Actualizar portadas de los tonos...
            if ($request->has('set_cover')) {
                foreach ($request->set_cover as $varianteId => $fotoIdPortada) {
                    \App\Models\ProductImage::where('product_variant_id', $varianteId)->update(['es_portada' => false]);
                    \App\Models\ProductImage::where('id', $fotoIdPortada)->update(['es_portada' => true]);
                }
            }

            // Procesar las variantes...
            foreach ($request->variantes as $vId => $datos) {
                if (isset($datos['id'])) {
                    $variante = ProductVariant::find($datos['id']);
                    $variante->update($datos);
                } else {
                    $variante = $producto->variantes()->create($datos);
                }

                if (isset($datos['imagenes'])) {
                    foreach ($datos['imagenes'] as $indexFoto => $foto) {
                        $ruta = $foto->store('productos', 'public');
                        \App\Models\ProductImage::create([
                            'product_id' => $producto->id,
                            'product_variant_id' => $variante->id,
                            'ruta' => $ruta,
                            'es_portada' => ($indexFoto === 0 && $variante->imagenes()->count() === 0) 
                        ]);
                    }
                }
            }
        });

        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente.');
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

    public function toggleEstrella($id)
    {
        $producto = Product::findOrFail($id);
        $producto->es_estrella = !$producto->es_estrella; // Invierte el valor
        $producto->save();

        return redirect()->back()->with('success', 'Estatus de Producto Estrella actualizado.');
    }
}
