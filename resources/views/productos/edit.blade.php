<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar {{ $producto->nombre }} - Universo Bisú</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 800px; margin: auto; background: #f4f6f9; }
        .panel { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .campo { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e;}
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;}
        .btn-update { background: #2c3e50; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; margin-top: 20px; font-weight: bold;}
        .btn-update:hover { background: #1a252f; }
        .variante-box { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; background: #fdfdfd; }
        .portada-box { border: 1px solid #b3d4fc; padding: 15px; margin-bottom: 20px; border-radius: 5px; background: #eef6ff; }
        .galeria-edit { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px; border-top: 1px solid #eee; padding-top: 10px;}
        .thumbnail-box { border: 1px solid #ccc; padding: 5px; width: 100px; text-align: center; border-radius: 4px; background: white; }
        .thumbnail-box img { width: 100%; height: 80px; object-fit: cover; border-radius: 3px; }
        .control-portada { display: flex; flex-direction: column; gap: 3px; font-size: 11px; margin-top: 3px; color: #555;}
        .label-portada { color: #27ae60; font-weight: bold; }
    </style>
</head>
<body>

    <div class="panel">
        <h1>Editando: {{ $producto->nombre }}</h1>

        <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div style="background: #e74c3c; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <strong>¡Atención! La foto no se guardó por lo siguiente:</strong>
                    <ul style="margin-top: 5px; margin-bottom: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h3>1. Información General</h3>
            <div class="campo">
                <label>Categoría y Subcategoría:</label>
                <select name="category_id" required>
                    @foreach($categorias as $padre)
                        <optgroup label="{{ $padre->nombre }}">
                            <option value="{{ $padre->id }}" {{ $producto->category_id == $padre->id ? 'selected' : '' }}>
                                Toda la categoría: {{ $padre->nombre }}
                            </option>
                            @foreach($padre->subcategorias as $hija)
                                <option value="{{ $hija->id }}" {{ $producto->category_id == $hija->id ? 'selected' : '' }}>
                                    &nbsp;&nbsp;&nbsp;↳ {{ $hija->nombre }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div class="campo">
                <label>Nombre del Producto:</label>
                <input type="text" name="nombre" value="{{ $producto->nombre }}" required>
            </div>

            <div class="portada-box">
                <label style="color: #2980b9; font-size: 18px;">Imagen de Portada (Para el Inicio):</label>
                
                @php $rutaFoto = $producto->Imagen ?? $producto->imagen; @endphp
                
                @if($rutaFoto)
                    <div style="margin-bottom: 15px; display: flex; gap: 15px; align-items: center;">
                        <img src="{{ asset('storage/' . $rutaFoto) }}" alt="Portada Actual" style="width: 120px; height: 120px; object-fit: cover; border-radius: 5px; border: 1px solid #ccc; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        <p style="font-size: 13px; color: #555;">Esta es la imagen que tus clientes ven en la página principal.</p>
                    </div>
                @else
                    <p style="font-size: 13px; color: #e74c3c; margin-bottom: 15px; font-weight: bold;">⚠️ No hay imagen de portada. El producto se verá en gris en el inicio.</p>
                @endif

                <div class="campo" style="margin-bottom: 0;">
                    <label>Subir o cambiar portada:</label>
                    <input type="file" name="Imagen" accept="image/*" style="background: white;">
                </div>
            </div>
            <h3>2. Tonos, Precios, Stock y Galerías</h3>
            @foreach($producto->variantes as $index => $v)
                <div class="variante-box">
                    <input type="hidden" name="variantes[{{$index}}][id]" value="{{ $v->id }}">
                    
                    <div style="display: flex; gap: 15px; margin-bottom: 10px;">
                        <div class="campo" style="flex: 2;">
                            <label>Nombre del Tono/Color:</label>
                            <input type="text" name="variantes[{{$index}}][color_nombre]" value="{{ $v->color_nombre }}">
                        </div>
                        <div class="campo" style="flex: 1;">
                            <label>Precio Normal ($):</label>
                            <input type="number" name="variantes[{{$index}}][precio_normal]" step="0.01" value="{{ $v->precio_normal }}">
                        </div>
                        <div class="campo" style="flex: 1;">
                            <label>Stock disponible:</label>
                            <input type="number" name="variantes[{{$index}}][stock]" value="{{ $v->stock }}">
                        </div>
                    </div>

                    <label>Imágenes de este tono:</label>
                    <div class="galeria-edit">
                        @foreach($v->imagenes as $indexFoto => $foto)
                            <div class="thumbnail-box">
                                <img src="{{ asset('storage/' . $foto->ruta) }}" alt="Miniatura">
                                
                                <div class="control-portada">
                                    <label>
                                        <input type="radio" name="set_cover[{{$v->id}}]" value="{{ $foto->id }}" 
                                            {{ $foto->es_portada ? 'checked' : '' }}>
                                        <span class="{{ $foto->es_portada ? 'label-portada' : '' }}">Portada</span>
                                    </label>
                                    
                                    <label style="color: #e74c3c;">
                                        <input type="checkbox" name="delete_images[]" value="{{ $foto->id }}">
                                        Borrar
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="campo" style="margin-top: 10px;">
                        <label>Subir nuevas fotos para este tono:</label>
                        <input type="file" name="variantes[{{$index}}][imagenes][]" multiple accept="image/*">
                    </div>
                </div>
            @endforeach

            <button type="submit" class="btn-update">Actualizar Todo el Producto</button>
        </form>
    </div>

</body>
</html>