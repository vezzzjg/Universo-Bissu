<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración - Universo Bisú</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 900px; margin: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-nuevo { background: #2c3e50; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f4f4f4; }
        .img-miniatura { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        .btn-editar { color: #2980b9; text-decoration: none; font-weight: bold; margin-right: 10px; }
        .btn-eliminar { background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; }
    </style>
</head>
<body>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('dashboard') }}" style="text-decoration: none; color: #3498db; font-weight: bold;">
            ← Volver al Centro de Mando
        </a>
    </div>

    <div class="header">
        <h1>Inventario de Universo Bisú</h1>
        <a href="{{ route('productos.create') }}" class="btn-nuevo">+ Añadir Maquillaje</a>
    </div>

    @if (session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

@foreach ($productosAgrupados as $nombreCategoria => $productos)
    <h2 style="color: #2c3e50; margin-top: 30px; border-bottom: 2px solid #ecf0f1; padding-bottom: 5px;">
        📂 {{ $nombreCategoria }}
    </h2>
    
    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Estrella</th>
                <th>Variantes/Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $producto)
            <tr>
                <td>
                    @php
                        // Buscamos la foto de portada directamente en el producto
                        $portada = $producto->imagenes->where('es_portada', true)->first();
                    @endphp

                    @if($portada)
                        <img src="{{ asset('storage/' . $portada->ruta) }}" alt="Portada" class="img-miniatura">
                    @else
                        <span style="color: #999; font-size: 12px;">Sin foto</span>
                    @endif
                </td>
                <td>
                    <strong>{{ $producto->nombre }}</strong>
                    <br>
                    @if($producto->categoria && $producto->categoria->parent_id)
                        <small style="color: #7f8c8d;">Subcategoría</small>
                    @endif
                </td>
                <td style="text-align: center;">
                    <form action="{{ route('productos.toggleEstrella', $producto->id) }}" method="POST">
                        @csrf
                        <button type="submit" style="background: none; border: none; cursor: pointer; font-size: 20px;">
                            {{ $producto->es_estrella ? '⭐' : '☆' }}
                        </button>
                    </form>
                </td>
                <td>
                    {{ $producto->variantes->count() }} tonos 
                    <br>
                    <small>Stock total: {{ $producto->variantes->sum('stock') }} pzs</small>
                </td>
                <td>
                    <a href="{{ route('productos.edit', $producto->id) }}" class="btn-editar">Editar</a>
                    
                    <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-eliminar" onclick="return confirm('¿Seguro que deseas eliminar este maquillaje y TODAS sus variantes?')">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endforeach

</body>
</html>