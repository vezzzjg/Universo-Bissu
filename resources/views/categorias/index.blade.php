<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestor de Categorías - Universo Bisú</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 1000px; margin: auto; background: #f4f6f9; }
        h1 { color: #2c3e50; }
        .grid-container { display: flex; gap: 30px; margin-top: 20px; }
        .panel { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex: 1; }
        .campo { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e;}
        input[type="text"], select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;}
        .btn-principal { background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold;}
        .btn-eliminar { background: #e74c3c; color: white; border: none; padding: 3px 8px; border-radius: 3px; cursor: pointer; font-size: 12px; margin-left: 10px;}
        .btn-editar { background: #f39c12; color: white; border: none; padding: 3px 8px; border-radius: 3px; cursor: pointer; font-size: 12px; text-decoration: none; margin-left: 10px;}
        .btn-atacho { 
            background: #27ae60; 
            color: white; 
            border: none; 
            padding: 3px 8px; 
            border-radius: 3px; 
            cursor: pointer; 
            font-size: 12px; 
            text-decoration: none; 
            margin-left: 10px;
            font-weight: bold;
        }
        ul { list-style-type: none; padding-left: 0; }
        .padre-item { background: #ecf0f1; padding: 10px; margin-bottom: 10px; border-radius: 5px; font-weight: bold; display: flex; justify-content: space-between; align-items: center;}
        .hijas-lista { padding-left: 20px; margin-top: 5px; }
        .hija-item { padding: 8px; border-bottom: 1px dashed #ccc; font-weight: normal; color: #555; display: flex; justify-content: space-between; align-items: center;}
        .alert-success { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .nav-links { margin-bottom: 20px; }
        .nav-links a { text-decoration: none; color: #2980b9; font-weight: bold; margin-right: 15px; }
    </style>
</head>
<body>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('dashboard') }}" style="text-decoration: none; color: #3498db; font-weight: bold;">
            ← Volver al Centro de Mando
        </a>
    </div>

    <div class="nav-links">
        <a href="{{ route('productos.index') }}">← Volver al Inventario</a>
        <a href="{{ route('productos.create') }}">+ Añadir Maquillaje</a>
    </div>

    <h1>Gestor de Categorías</h1>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="grid-container">
        <div class="panel">
            <h3>Añadir Nueva Categoría</h3>
            <form action="{{ route('categorias.store') }}" method="POST">
                @csrf
                <div class="campo">
                    <label>Nombre de la Categoría:</label>
                    <input type="text" name="nombre" placeholder="Ej: Labios, Ojos, Delineadores..." required>
                </div>
                
                <div class="campo">
                    <label>¿Es una subcategoría?</label>
                    <select name="parent_id">
                        <option value="">No, es una categoría principal</option>
                        <optgroup label="Sí, colocar dentro de:">
                            @foreach($padres as $padre)
                                <option value="{{ $padre->id }}">{{ $padre->nombre }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>

                <button type="submit" class="btn-principal">+ Guardar Categoría</button>
            </form>
        </div>

        <div class="panel">
            <h3>Árbol Actual</h3>
            @if($categorias->isEmpty())
                <p style="color: #7f8c8d;">No hay categorías aún. Crea la primera a la izquierda.</p>
            @else
                <ul>
                    @foreach($categorias as $padre)
                                    <li class="padre-item">
                                        <span>
                                            📁 {{ $padre->nombre }}
                                            <button type="button" class="btn-atacho" onclick="prepararSubcategoria({{ $padre->id }})">
                                                + Añadir subcategoría
                                            </button>
                                        </span>
                                        <div>
                                            <a href="{{ route('categorias.edit', $padre->id) }}" class="btn-editar">Editar</a>
                                            <form action="{{ route('categorias.destroy', $padre->id) }}" method="POST" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn-eliminar" onclick="return confirm('¿Seguro? Si borras esto, también se borrarán sus subcategorías.')">Borrar</button>
                                            </form>
                                        </div>
                                    </li>
                        
                        @if($padre->subcategorias->count() > 0)
                            <ul class="hijas-lista">
                                @foreach($padre->subcategorias as $hija)
                                    <li class="hija-item">
                                        <span>↳ {{ $hija->nombre }}</span>
                                        <a href="{{ route('categorias.edit', $hija->id) }}" class="btn-editar">Editar</a>
                                        <form action="{{ route('categorias.destroy', $hija->id) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-eliminar" onclick="return confirm('¿Eliminar esta subcategoría?')">Borrar</button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <script>
    function prepararSubcategoria(padreId) {
        // 1. Buscamos el menú desplegable (select) del formulario
        const selectPadre = document.querySelector('select[name="parent_id"]');
        
        // 2. Cambiamos el valor al ID del padre que tocamos
        selectPadre.value = padreId;
        
        // 3. Ponemos el foco en el nombre para empezar a escribir de inmediato
        const inputNombre = document.querySelector('input[name="nombre"]');
        inputNombre.focus();
        
        // 4. (Opcional) Un efecto visual para que el admin sepa que algo cambió
        inputNombre.placeholder = "Escribe el nombre de la subcategoría...";
        inputNombre.style.border = "2px solid #27ae60";
        setTimeout(() => { inputNombre.style.border = "1px solid #ccc"; }, 2000);
    }
</script>

</body>
</html>