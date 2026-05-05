<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios - Universo Bisú</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 1000px; margin: auto; background: #f4f6f9; }
        .panel { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        .badge-admin { background: #e74c3c; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-cliente { background: #3498db; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .btn-cambiar { background: #f39c12; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px; }
        .nav-links a { text-decoration: none; color: #2980b9; font-weight: bold; margin-right: 15px; }
    </style>
</head>
<body>

    <div class="nav-links" style="margin-bottom: 20px;">
        <a href="{{ route('dashboard') }}">← Centro de Mando</a>
        <a href="{{ route('productos.index') }}">← Ir a Productos</a>
        <a href="{{ route('categorias.index') }}">← Ir a Categorías</a>
    </div>

    <div class="panel">
        <h1>Clientes y Administradores</h1>

        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Rol</th>
                    <th>Registro</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->name }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>{{ $usuario->telefono ?? 'No registrado' }}</td>
                        <td>
                            @if($usuario->rol === 'admin')
                                <span class="badge-admin">Admin</span>
                            @else
                                <span class="badge-cliente">Cliente</span>
                            @endif
                        </td>
                        <td>{{ $usuario->created_at->format('d/m/Y') }}</td>
                        <td>
                            <form action="{{ route('usuarios.toggleRol', $usuario->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-cambiar">
                                    Hacer {{ $usuario->rol === 'admin' ? 'Cliente' : 'Admin' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #7f8c8d;">Aún no hay usuarios registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>