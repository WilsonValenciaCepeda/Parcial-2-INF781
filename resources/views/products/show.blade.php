<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ver Producto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold">ID</label>
                        <p>{{ $product->id }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold">Nombre</label>
                        <p>{{ $product->name }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold">Descripción</label>
                        <p>{{ $product->description ?? 'Sin descripción' }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold">Precio</label>
                        <p>Bs. {{ $product->price }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold">Stock</label>
                        <p>{{ $product->stock }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold">Almacén</label>
                        <p>{{ $product->warehouse->name ?? 'N/A' }}</p>
                    </div>
                    
                    <a href="{{ route('products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                        Volver
                    </a>
                    
                    @can('editar productos')
                        <a href="{{ route('products.edit', $product) }}" class="bg-yellow-500 text-white px-4 py-2 rounded ml-2">
                            Editar
                        </a>
                    @endcan
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>