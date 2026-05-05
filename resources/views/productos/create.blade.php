<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Añadir Maquillaje (Con Variantes) - Universo Bisú</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 800px; margin: auto; }
        .campo { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"], textarea, select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-principal { background: #2c3e50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; margin-top: 20px;}
        .btn-principal:hover { background: #1a252f; }
        .variante-box { border: 2px dashed #bdc3c7; padding: 15px; margin-bottom: 15px; border-radius: 8px; position: relative; background: #f9f9f9;}
        .portada-box { border: 1px solid #b3d4fc; padding: 15px; margin-bottom: 20px; border-radius: 5px; background: #eef6ff; }
        .btn-add-variante { background: #27ae60; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; margin-bottom: 20px;}
        .btn-remove-variante { background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; position: absolute; top: 10px; right: 10px;}
        .nota-ayuda { font-size: 13px; color: #666; margin-top: -3px; margin-bottom: 8px; display: block; }
    </style>
</head>
<body>

    <h1>Nuevo Maquillaje para Universo Bisú</h1>

    <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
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
        
        <h3>1. Información General del Producto</h3>
        
        <div class="campo">
            <label>Categoría y Subcategoría:</label>
            <select name="category_id" required>
                <option value="">-- Selecciona dónde aparecerá este producto --</option>
                @foreach($categorias as $padre)
                    <optgroup label="{{ $padre->nombre }}">
                        <option value="{{ $padre->id }}">Toda la categoría: {{ $padre->nombre }}</option>
                        @foreach($padre->subcategorias as $hija)
                            <option value="{{ $hija->id }}"> &nbsp;&nbsp;&nbsp;↳ {{ $hija->nombre }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label>Nombre del producto (Ej: Tintaline Labios):</label>
            <input type="text" name="nombre" required>
        </div>

        <div class="portada-box">
            <label style="color: #2980b9; font-size: 16px;">Imagen de Portada (Vitrina Pública):</label>
            <input type="file" name="Imagen" id="Imagen" accept="image/*" style="background: white;">
            <p style="font-size: 12px; color: #7f8c8d; margin-top: 5px;">Esta es la foto principal que se mostrará en el catálogo general (Sugerencia: 800x800 px).</p>
        </div>

        <div class="campo">
            <label>Descripción General:</label>
            <textarea name="descripcion" rows="3"></textarea>
        </div>

        <div class="campo">
            <label>Acerca de este artículo (características clave):</label>
            <textarea name="acerca_de" rows="3" placeholder="Ej: Larga duración, acabado mate, resistente al agua..."></textarea>
        </div>

        <div class="campo" style="background: #fff3cd; padding: 10px; border-radius: 5px; border: 1px solid #ffeeba;">
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="checkbox" name="es_estrella" value="1" style="width: 20px; height: 20px;">
                ⭐ Marcar como "Producto Estrella" (Destacado en su categoría)
            </label>
        </div>

        <hr>

        <h3>2. Precios, Stock y Colores</h3>
        <span class="nota-ayuda">Si el producto NO tiene colores diferentes, usa esta primera caja escribiendo "Estándar" en el tono para fijar su precio y fotos.</span>
        
        <button type="button" class="btn-add-variante" id="btn-add-variante">+ Añadir otro color / variante</button>

        <div id="contenedor-variantes">
            <div class="variante-box">
                <h4>Color / Variante 1 (Principal)</h4>
                <div class="campo">
                    <label>Nombre del Tono (Ej: Mora Azul, o "Estándar"):</label>
                    <input type="text" name="variantes[0][color_nombre]" value="Estándar" required>
                </div>
                <div style="display: flex; gap: 15px;">
                    <div class="campo" style="flex: 1;">
                        <label>Precio Normal ($):</label>
                        <input type="number" name="variantes[0][precio_normal]" step="0.01" required>
                    </div>
                    <div class="campo" style="flex: 1;">
                        <label>Precio Descuento ($) (Opcional):</label>
                        <input type="number" name="variantes[0][precio_descuento]" step="0.01">
                    </div>
                    <div class="campo" style="flex: 1;">
                        <label>Stock disponible:</label>
                        <input type="number" name="variantes[0][stock]" required>
                    </div>
                </div>
                <div class="campo">
                    <label>Fotos de este producto/tono:</label>
                    <input type="file" name="variantes[0][imagenes][]" accept="image/*" multiple required>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-principal">Guardar Producto Completo</button>
    </form>

    <script>
        let varianteIndex = 1;

        document.getElementById('btn-add-variante').addEventListener('click', function() {
            const contenedor = document.getElementById('contenedor-variantes');
            const nuevaVariante = document.createElement('div');
            nuevaVariante.className = 'variante-box';
            
            nuevaVariante.innerHTML = `
                <button type="button" class="btn-remove-variante" onclick="this.parentElement.remove()">X Quitar</button>
                <h4>Color / Variante Extra</h4>
                <div class="campo">
                    <label>Nombre del Tono:</label>
                    <input type="text" name="variantes[${varianteIndex}][color_nombre]" required>
                </div>
                <div style="display: flex; gap: 15px;">
                    <div class="campo" style="flex: 1;">
                        <label>Precio Normal ($):</label>
                        <input type="number" name="variantes[${varianteIndex}][precio_normal]" step="0.01" required>
                    </div>
                    <div class="campo" style="flex: 1;">
                        <label>Precio Descuento ($):</label>
                        <input type="number" name="variantes[${varianteIndex}][precio_descuento]" step="0.01">
                    </div>
                    <div class="campo" style="flex: 1;">
                        <label>Stock:</label>
                        <input type="number" name="variantes[${varianteIndex}][stock]" required>
                    </div>
                </div>
                <div class="campo">
                    <label>Fotos exclusivas de este tono:</label>
                    <input type="file" name="variantes[${varianteIndex}][imagenes][]" accept="image/*" multiple required>
                </div>
            `;
            
            contenedor.appendChild(nuevaVariante);
            varianteIndex++;
        });
    </script>
</body>
</html>