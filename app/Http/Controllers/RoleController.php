<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Cache;

class RoleController extends Controller
{
    /**
     * Display a listing of roles.
     */
    public function index()
    {
        $roles = Role::where('guard_name', 'web')->get();
        $permissions = Permission::where('guard_name', 'web')->get();
        
        return view('roles.index', compact('roles', 'permissions'));
    }
    
    /**
     * Show the form for creating a new role.
     */
    public function create()
    {
        $permissions = Permission::where('guard_name', 'web')->get();
        return view('roles.create', compact('permissions'));
    }
    
    /**
     * Store a newly created role.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
            'permissions' => 'array',
        ]);
        
        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'web'
        ]);
        
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }
        
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        return redirect()->route('roles.index')
            ->with('success', 'Rol creado exitosamente.');
    }
    
    /**
     * Show the form for editing a role.
     */
    public function edit(Role $role)
    {
        if ($role->name === 'admin') {
            return redirect()->route('roles.index')
                ->with('error', 'El rol admin no puede ser modificado.');
        }
        
        $permissions = Permission::where('guard_name', 'web')->get();
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        
        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }
    
    /**
     * Update the specified role.
     */
    public function update(Request $request, Role $role)
    {
        if ($role->name === 'admin') {
            return redirect()->route('roles.index')
                ->with('error', 'El rol admin no puede ser modificado.');
        }
        
        $request->validate([
            'name' => 'required|string|unique:roles,name,' . $role->id,
            'permissions' => 'array',
        ]);
        
        $role->update(['name' => $request->name]);
        
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        } else {
            $role->syncPermissions([]);
        }
        
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        return redirect()->route('roles.index')
            ->with('success', 'Rol actualizado exitosamente.');
    }
    
    /**
     * Remove the specified role.
     */
    public function destroy(Role $role)
    {
        if ($role->name === 'admin') {
            return redirect()->route('roles.index')
                ->with('error', 'El rol admin no puede ser eliminado por razones de seguridad.');
        }
        
        $role->delete();
        
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        return redirect()->route('roles.index')
            ->with('success', 'Rol eliminado exitosamente.');
    }
    
    /**
     * Assign permissions to a role (AJAX o form)
     */
    public function assignPermissions(Request $request, Role $role)
    {
        if ($role->name === 'admin') {
            return response()->json(['error' => 'No se puede modificar admin'], 403);
        }
        
        $request->validate([
            'permissions' => 'required|array',
        ]);
        
        $role->syncPermissions($request->permissions);
        
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        return redirect()->route('roles.index')
            ->with('success', 'Permisos asignados correctamente.');
    }
}