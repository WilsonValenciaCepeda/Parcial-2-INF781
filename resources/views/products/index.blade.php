<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Productos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if(session('success'))
                        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    @can('crear productos')
                        <a href="{{ route('products.create') }}" 
                           class="mb-4 inline-block bg-blue-500 text-white px-4 py-2 rounded">
                            + Crear Producto
                        </a>
                    @endcan
                    
                    <table class="min-w-full border">
                        <thead>
                            <tr><th class="border px-4 py-2">ID</th>
                                <th class="border px-4 py-2">Nombre</th>
                                <th class="border px-4 py-2">Precio</th>
                                <th class="border px-4 py-2">Stock</th>
                                <th class="border px-4 py-2">Almacén</th>
                                <th class="border px-4 py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products->sortBy('id') as $product)
                            <tr>
                                <td class="border px-4 py-2">{{ $product->id }}</td>
                                <td class="border px-4 py-2">{{ $product->name }}</td>
                                <td class="border px-4 py-2">Bs. {{ $product->price }}</td>
                                <td class="border px-4 py-2">{{ $product->stock }}</td>
                                <td class="border px-4 py-2">{{ $product->warehouse->name }}</td>
                                <td class="border px-4 py-2">
                                    <a href="{{ route('products.show', $product) }}" 
                                       class="text-blue-600">Ver</a>
                                    
                                    @can('editar productos')
                                        <a href="{{ route('products.edit', $product) }}" 
                                           class="text-yellow-600 ml-2">Editar</a>
                                    @endcan
                                    
                                    @can('eliminar productos')
                                        <form action="{{ route('products.destroy', $product) }}" 
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 ml-2"
                                                    onclick="return confirm('¿Eliminar?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    {{ $products->links() }}
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>