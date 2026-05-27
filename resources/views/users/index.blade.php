<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestionar Roles de Usuarios') }}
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
                    
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead style="background-color: #f3f4f6;">
                                <tr>
                                    <th style="border: 1px solid #d1d5db; padding: 8px; text-align: left;">ID</th>
                                    <th style="border: 1px solid #d1d5db; padding: 8px; text-align: left;">Email</th>
                                    <th style="border: 1px solid #d1d5db; padding: 8px; text-align: left;">Roles Actuales</th>
                                    <th style="border: 1px solid #d1d5db; padding: 8px; text-align: left;">Asignar Rol</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr>
                                    <td style="border: 1px solid #d1d5db; padding: 8px;">{{ $user->id }}</td>
                                    <td style="border: 1px solid #d1d5db; padding: 8px;">{{ $user->email }}</td>
                                    <td style="border: 1px solid #d1d5db; padding: 8px;">
                                        @forelse($user->roles as $role)
                                            <span style="background-color: #dbeafe; color: #1e40af; padding: 4px 8px; border-radius: 4px; font-size: 12px; display: inline-flex; align-items: center; margin-right: 4px; margin-bottom: 4px;">
                                                {{ $role->name }}
                                                <form method="POST" action="{{ route('users.removeRole', [$user, $role->name]) }}" style="display: inline; margin-left: 4px;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="color: #dc2626; background: none; border: none; cursor: pointer; font-weight: bold;" onclick="return confirm('¿Quitar rol {{ $role->name }}?')">
                                                        ✖
                                                    </button>
                                                </form>
                                            </span>
                                        @empty
                                            <span style="color: #9ca3af;">Sin roles</span>
                                        @endforelse
                                    </td>
                                    <td style="border: 1px solid #d1d5db; padding: 8px;">
                                        <form method="POST" action="{{ route('users.assignRole', $user) }}" style="display: flex; gap: 8px; align-items: center;">
                                            @csrf
                                            <select name="role" style="border: 1px solid #d1d5db; border-radius: 4px; padding: 4px 8px; font-size: 14px;" required>
                                                <option value="">-- Seleccionar rol --</option>
                                                @foreach($roles as $role)
                                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" style="background-color: #22c55e; color: white; padding: 4px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;">
                                                Asignar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e5e7eb;">
                        <a href="{{ route('roles.index') }}" style="color: #2563eb; text-decoration: underline;">
                            ← Gestionar Roles y Permisos
                        </a>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>