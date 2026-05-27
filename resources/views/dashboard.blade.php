<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-6">
                        <p class="text-lg text-gray-700">✅ You're logged in as <strong>{{ Auth::user()->email }}</strong></p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        
                        {{-- Gestionar Productos --}}
                        @can('ver productos')
                        <a href="{{ route('products.index') }}" 
                           class="block p-6 bg-blue-50 hover:bg-blue-100 rounded-lg shadow transition">
                            <div class="text-3xl mb-2">📦</div>
                            <h3 class="font-bold text-lg text-blue-800">Gestionar Productos</h3>
                            <p class="text-sm text-blue-600 mt-1">Ver, editar y eliminar productos</p>
                        </a>
                        @endcan
                        
                        {{-- Crear Producto --}}
                        @can('crear productos')
                        <a href="{{ route('products.create') }}" 
                           class="block p-6 bg-green-50 hover:bg-green-100 rounded-lg shadow transition">
                            <div class="text-3xl mb-2">➕</div>
                            <h3 class="font-bold text-lg text-green-800">Crear Producto</h3>
                            <p class="text-sm text-green-600 mt-1">Agregar nuevo producto al inventario</p>
                        </a>
                        @endcan
                        
                        {{-- Gestionar Roles --}}
                        @can('gestionar roles')
                        <a href="{{ route('roles.index') }}" 
                           class="block p-6 bg-red-50 hover:bg-red-100 rounded-lg shadow transition">
                            <div class="text-3xl mb-2">👥</div>
                            <h3 class="font-bold text-lg text-red-800">Gestionar Roles</h3>
                            <p class="text-sm text-red-600 mt-1">Crear, editar y eliminar roles</p>
                        </a>
                        @endcan
                        
                        {{-- Asignar Roles a Usuarios --}}
                        @can('gestionar roles')
                        <a href="{{ route('users.index') }}" 
                           class="block p-6 bg-purple-50 hover:bg-purple-100 rounded-lg shadow transition">
                            <div class="text-3xl mb-2">👤</div>
                            <h3 class="font-bold text-lg text-purple-800">Asignar Roles</h3>
                            <p class="text-sm text-purple-600 mt-1">Asignar/quitar roles a usuarios</p>
                        </a>
                        @endcan
                        
                        {{-- NUEVO: Gestionar Movimientos --}}
                        @can('registrar movimiento')
                        <a href="{{ route('movements.index') }}" 
                           class="block p-6 bg-orange-50 hover:bg-orange-100 rounded-lg shadow transition">
                            <div class="text-3xl mb-2">📊</div>
                            <h3 class="font-bold text-lg text-orange-800">Gestionar Movimientos</h3>
                            <p class="text-sm text-orange-600 mt-1">Registrar y aprobar movimientos de inventario</p>
                        </a>
                        @endcan
                        
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>