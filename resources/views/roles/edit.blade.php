<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Rol') }}: {{ $role->name }}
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
                    
                    <form method="POST" action="{{ route('roles.update', $role) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-gray-700">Nombre del Rol</label>
                            <input type="text" name="name" value="{{ old('name', $role->name) }}" required 
                                   class="w-full border rounded px-3 py-2">
                            @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Permisos</label>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                @foreach($permissions as $permission)
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="permissions[]" 
                                               value="{{ $permission->name }}"
                                               @if(in_array($permission->name, $rolePermissions)) checked @endif
                                               class="mr-2">
                                        {{ $permission->name }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                            Actualizar Rol
                        </button>
                        <a href="{{ route('roles.index') }}" class="ml-2 text-gray-600">Cancelar</a>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>