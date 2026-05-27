<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Producto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form method="POST" action="{{ route('products.update', $product) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-gray-700">Nombre</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required 
                                   class="w-full border rounded px-3 py-2">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700">Descripción</label>
                            <textarea name="description" rows="3" 
                                      class="w-full border rounded px-3 py-2">{{ old('description', $product->description) }}</textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700">Precio</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required 
                                   class="w-full border rounded px-3 py-2">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700">Stock</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required 
                                   class="w-full border rounded px-3 py-2">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700">Almacén</label>
                            <select name="warehouse_id" required class="w-full border rounded px-3 py-2">
                                @foreach($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}" @if($warehouse->id == $product->warehouse_id) selected @endif>
                                        {{ $warehouse->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                            Actualizar
                        </button>
                        <a href="{{ route('products.index') }}" class="ml-2 text-gray-600">Cancelar</a>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>