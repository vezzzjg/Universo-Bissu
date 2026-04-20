<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Maquillaje - Universo Bisú</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 800px; margin: auto; }
        .campo { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .galeria-gestion { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; margin-top: 20px; border: 1px solid #ddd; padding: 15px; border-radius: 8px; }
        .foto-item { text-align: center; border: 1px solid #eee; padding: 5px; position: relative; }
        .foto-item img { width: 100%; height: 120px; object-fit: cover; border-radius: 4px; }
        .badge-portada { position: absolute; top: 5px; left: 5px; background: #27ae60; color: white; padding: 2px 5px; font-size: 10px; border-radius: 3px; }
        .btn-update { background: #2c3e50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-set-cover { background: #f39c12; color: white; border: none; padding: 5px; font-size: 12px; cursor: pointer; margin-top: 5px; border-radius: 3px; width: 100%; }
    </style>
</head>
<body>

    <h1>Editar: {{ $producto->nombre }}</h1>

    <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="campo">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="{{ $producto->nombre }}" required>
        </div>

        <div class="campo">
            <label>Descripción:</label>
            <textarea name="descripcion" rows="3">{{ $producto->descripcion }}</textarea>
        </div>

        <div class="campo">
            <label>Acerca de este artículo:</label>
            <textarea name="acerca_de" rows="3">{{ $producto->acerca_de }}</textarea>
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="campo" style="flex: 1;">
                <label>Precio ($):</label>
                <input type="number" name="precio" step="0.01" value="{{ $producto->precio }}" required>
            </div>
            <div class="campo" style="flex: 1;">
                <label>Stock:</label>
                <input type="number" name="stock" value="{{ $producto->stock }}" required>
            </div>
        </div>

        <h3>Gestión de Galería</h3>
        <p><small>Añadir más fotos:</small></p>
        <input type="file" name="nuevas_imagenes[]" multiple accept="image/*">

        <div class="galeria-gestion">
            @foreach($producto->imagenes as $foto)
                <div class="foto-item">
                    @if($foto->es_portada)
                        <span class="badge-portada">PORTADA</span>
                    @endif
                    <img src="{{ asset('storage/' . $foto->ruta) }}">
                    
                    @if(!$foto->es_portada)
                        <button type="button" class="btn-set-cover" onclick="event.preventDefault(); document.getElementById('form-cover-{{ $foto->id }}').submit();">
                            Poner como Portada
                        </button>
                    @endif
                </div>
            @endforeach
        </div>

        <br>
        <button type="submit" class="btn-update">Guardar todos los cambios</button>
    </form>

    @foreach($producto->imagenes as $foto)
        <form id="form-cover-{{ $foto->id }}" action="{{ route('productos.setCover', $foto->id) }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endforeach

</body>
</html>