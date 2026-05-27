<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Roles') }}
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
                    
                    <a href="{{ route('roles.create') }}" 
                       class="mb-4 inline-block bg-blue-500 text-white px-4 py-2 rounded">
                        + Crear Nuevo Rol
                    </a>
                    
                    <table class="min-w-full border">
                        <thead>
                            <tr>
                                <th class="border px-4 py-2">ID</th>
                                <th class="border px-4 py-2">Nombre</th>
                                <th class="border px-4 py-2">Guard</th>
                                <th class="border px-4 py-2">Permisos</th>
                                <th class="border px-4 py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $role)
                            <tr>
                                <td class="border px-4 py-2">{{ $role->id }}</td>
                                <td class="border px-4 py-2 font-semibold">
                                    {{ $role->name }}
                                    @if($role->name === 'admin')
                                        <span class="text-xs text-red-500">(protegido)</span>
                                    @endif
                                </td>
                                <td class="border px-4 py-2">{{ $role->guard_name }}</td>
                                <td class="border px-4 py-2">
                                    @foreach($role->permissions as $perm)
                                        <span class="inline-block bg-gray-200 rounded px-2 py-1 text-xs m-1">
                                            {{ $perm->name }}
                                        </span>
                                    @endforeach
                                </td>
                                <td class="border px-4 py-2">
                                    <a href="{{ route('roles.edit', $role) }}" 
                                       class="text-yellow-600">Editar</a>
                                    
                                    @if($role->name !== 'admin')
                                        <form action="{{ route('roles.destroy', $role) }}" 
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 ml-2"
                                                    onclick="return confirm('¿Eliminar este rol?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>