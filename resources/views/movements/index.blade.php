<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Movimientos de Inventario') }}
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
                    
                    @if(session('error'))
                        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    {{-- Botón Registrar Movimiento --}}
                    @can('registrar movimiento')
                        <a href="{{ route('movements.create') }}" 
                           class="mb-4 inline-block bg-blue-500 text-white px-4 py-2 rounded">
                            + Registrar Movimiento
                        </a>
                    @endcan
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full border">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border px-4 py-2">ID</th>
                                    <th class="border px-4 py-2">Producto</th>
                                    <th class="border px-4 py-2">Tipo</th>
                                    <th class="border px-4 py-2">Cantidad</th>
                                    <th class="border px-4 py-2">Almacén</th>
                                    <th class="border px-4 py-2">Motivo</th>
                                    <th class="border px-4 py-2">Estado</th>
                                    <th class="border px-4 py-2">Creado por</th>
                                    <th class="border px-4 py-2">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($movements as $movement)
                                <tr class="hover:bg-gray-50">
                                    <td class="border px-4 py-2">{{ $movement->id }}</td>
                                    <td class="border px-4 py-2">{{ $movement->product->name }}</td>
                                    <td class="border px-4 py-2">
                                        @if($movement->type == 'entry')
                                            <span class="text-green-600 font-semibold">📥 ENTRADA</span>
                                        @else
                                            <span class="text-red-600 font-semibold">📤 SALIDA</span>
                                        @endif
                                    </td>
                                    <td class="border px-4 py-2">{{ $movement->quantity }}</td>
                                    <td class="border px-4 py-2">{{ $movement->warehouse->name }}</td>
                                    <td class="border px-4 py-2">{{ $movement->reason ?? '-' }}</td>
                                    <td class="border px-4 py-2">
                                        @if($movement->status == 'approved')
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded">✅ Aprobado</span>
                                        @elseif($movement->status == 'rejected')
                                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded">❌ Rechazado</span>
                                        @else
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded">⏳ Pendiente</span>
                                        @endif
                                    </td>
                                    <td class="border px-4 py-2">{{ $movement->creator->email }}</td>
                                    <td class="border px-4 py-2">
                                        @can('aprobar movimiento')
                                            @if($movement->status == 'pending')
                                                <form action="{{ route('movements.approve', $movement) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600"
                                                            onclick="return confirm('¿Aprobar este movimiento?')">
                                                        ✅ Aprobar
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $movements->links() }}
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>