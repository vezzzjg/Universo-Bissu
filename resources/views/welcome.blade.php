<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Universo Bisú - Tienda Oficial</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-bold text-purple-600">Universo Bisú</a>
                    <div class="hidden md:ml-6 md:flex md:space-x-4">
                        @foreach($categorias as $cat)
                            <a href="#" class="text-gray-600 hover:text-purple-500">{{ $cat->nombre }}</a>
                        @endforeach
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Mi Panel</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Entrar</a>
                            <a href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 underline">Registro</a>
                        @endauth
                    @endif
                    <a href="#" class="text-xl">🛒 <span class="text-sm font-bold">(0)</span></a>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-purple-100 py-16 text-center">
        <h1 class="text-4xl font-extrabold text-gray-900">Bienvenido a Universo Bisú</h1>
        <p class="mt-4 text-lg text-gray-600">Encuentra los mejores tonos para resaltar tu belleza.</p>
    </header>

    <main class="max-w-7xl mx-auto py-12 px-4">
        <h2 class="text-2xl font-bold text-gray-800 mb-8">Nuestros Productos</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @forelse($productos as $producto)
                @php 
                    // Ya solo tomamos la primera variante para mostrar el precio inicial en la tarjeta
                    $variantePrincipal = $producto->variantes->first();
                @endphp
                
                @php $rutaFotoVitrina = $producto->Imagen ?? $producto->imagen; @endphp

                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    <img src="{{ $rutaFotoVitrina ? asset('storage/' . $rutaFotoVitrina) : 'https://via.placeholder.com/300' }}" 
                         alt="{{ $producto->nombre }}" class="w-full h-56 object-cover">
                    
                    <div class="p-4">
                        <span class="text-xs font-semibold text-purple-500 uppercase">{{ $producto->categoria->nombre }}</span>
                        <h3 class="text-lg font-bold text-gray-900 mt-1">{{ $producto->nombre }}</h3>
                        <p class="text-gray-600 text-sm mt-1 line-clamp-2">{{ $producto->descripcion }}</p>
                        
                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-xl font-bold text-gray-900">${{ $variantePrincipal->precio_normal }}</span>
                            <a href="#" class="bg-purple-600 text-white px-4 py-2 rounded-md text-sm font-bold hover:bg-purple-700">Ver Tonos</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-500">Próximamente tendremos productos listos para ti.</p>
            @endforelse
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 py-8 text-center mt-12">
        <p class="text-gray-500">© 2026 Universo Bisú - ESCA Santo Tomás 6GM1</p>
    </footer>

</body>
</html>