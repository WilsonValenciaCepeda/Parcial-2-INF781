<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrar Movimiento de Inventario') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if($errors->any())
                        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('movements.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Producto</label>
                            <select name="product_id" required class="w-full border rounded px-3 py-2">
                                <option value="">Seleccionar producto...</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->name }} - Stock: {{ $product->stock }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Tipo de Movimiento</label>
                            <div class="flex gap-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="type" value="entry" required class="mr-2">
                                    📥 ENTRADA (ingresa stock)
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="type" value="exit" required class="mr-2">
                                    📤 SALIDA (sale stock)
                                </label>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Cantidad</label>
                            <input type="number" name="quantity" required min="1" 
                                   class="w-full border rounded px-3 py-2">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Almacén</label>
                            <select name="warehouse_id" required class="w-full border rounded px-3 py-2">
                                <option value="">Seleccionar almacén...</option>
                                @foreach($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Motivo (opcional)</label>
                            <textarea name="reason" rows="3" class="w-full border rounded px-3 py-2" 
                                      placeholder="Ej: Compra a proveedor, Venta, Devolución, etc."></textarea>
                        </div>
                        
                        <div class="flex gap-2">
                            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                Registrar Movimiento
                            </button>
                            <a href="{{ route('movements.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                                Cancelar
                            </a>
                        </div>
                        
                        @if(auth()->user()->can('aprobar movimiento'))
                            <div class="mt-4 p-3 bg-green-100 text-green-700 rounded">
                                💡 Nota: Como tienes permiso para aprobar, este movimiento se aprobará automáticamente.
                            </div>
                        @else
                            <div class="mt-4 p-3 bg-yellow-100 text-yellow-700 rounded">
                                ⏳ Nota: Este movimiento requiere aprobación de un supervisor.
                            </div>
                        @endif
                        
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>