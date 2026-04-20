<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Categoría - Universo Bisú</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 600px; margin: auto; background: #f4f6f9; }
        .panel { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .campo { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e;}
        input[type="text"], select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;}
        .btn-principal { background: #2980b9; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold;}
        .nav-links a { text-decoration: none; color: #7f8c8d; font-weight: bold; margin-bottom: 20px; display: inline-block; }
    </style>
</head>
<body>

    <div class="nav-links">
        <a href="{{ route('categorias.index') }}">← Volver al Gestor</a>
    </div>

    <div class="panel">
        <h2>Editar Categoría</h2>
        
        <form action="{{ route('categorias.update', $categoria->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="campo">
                <label>Nombre de la Categoría:</label>
                <input type="text" name="nombre" value="{{ $categoria->nombre }}" required>
            </div>
            
            <div class="campo">
                <label>Ubicación (¿Es subcategoría?):</label>
                <select name="parent_id">
                    <option value="">No, es una categoría principal</option>
                    <optgroup label="Sí, colocar dentro de:">
                        @foreach($padres as $padre)
                            <option value="{{ $padre->id }}" 
                                {{ $categoria->parent_id == $padre->id ? 'selected' : '' }}>
                                {{ $padre->nombre }}
                            </option>
                        @endforeach
                    </optgroup>
                </select>
            </div>

            <button type="submit" class="btn-principal">Guardar Cambios</button>
        </form>
    </div>

</body>
</html>