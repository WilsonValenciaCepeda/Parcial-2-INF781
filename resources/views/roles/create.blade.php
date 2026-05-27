<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Nuevo Rol') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form method="POST" action="{{ route('roles.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-gray-700">Nombre del Rol</label>
                            <input type="text" name="name" required 
                                   class="w-full border rounded px-3 py-2"
                                   placeholder="ej: auditor, gerente, ...">
                            @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Permisos</label>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                @foreach($permissions as $permission)
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="permissions[]" 
                                               value="{{ $permission->name }}"
                                               class="mr-2">
                                        {{ $permission->name }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                            Crear Rol
                        </button>
                        <a href="{{ route('roles.index') }}" class="ml-2 text-gray-600">Cancelar</a>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>