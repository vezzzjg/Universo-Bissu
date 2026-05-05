<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Centro de Mando - Universo Bisú') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold">¡Hola, {{ Auth::user()->name }}! 👋</h3>
                    <p class="text-gray-600 mt-1">Selecciona el módulo que deseas administrar hoy.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <a href="{{ route('productos.index') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 transition border-l-4 border-purple-500 block">
                    <div class="text-3xl mb-2">📦</div>
                    <h4 class="text-lg font-bold text-gray-800">Inventario</h4>
                    <p class="text-sm text-gray-500 mt-2">Gestiona maquillajes, tonos y existencias.</p>
                </a>

                <a href="{{ route('categorias.index') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 transition border-l-4 border-pink-500 block">
                    <div class="text-3xl mb-2">🏷️</div>
                    <h4 class="text-lg font-bold text-gray-800">Categorías</h4>
                    <p class="text-sm text-gray-500 mt-2">Organiza el catálogo (Rostro, Ojos, etc).</p>
                </a>

                <a href="{{ route('usuarios.index') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 transition border-l-4 border-blue-500 block">
                    <div class="text-3xl mb-2">👥</div>
                    <h4 class="text-lg font-bold text-gray-800">Clientes</h4>
                    <p class="text-sm text-gray-500 mt-2">Ver usuarios registrados y asignar roles.</p>
                </a>

                <a href="#" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 transition border-l-4 border-green-500 block opacity-75">
                    <div class="text-3xl mb-2">🛒</div>
                    <h4 class="text-lg font-bold text-gray-800">Ventas & Pedidos</h4>
                    <p class="text-sm text-gray-500 mt-2">Próximamente: Gestiona envíos y pagos.</p>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
