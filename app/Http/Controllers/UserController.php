<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->get();
        $roles = Role::where('guard_name', 'web')->get();
        return view('users.index', compact('users', 'roles'));
    }

    public function assignRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|exists:roles,name'
        ]);

        $user->assignRole($request->role);

        return redirect()->route('users.index')
            ->with('success', "Rol '{$request->role}' asignado a {$user->email}");
    }

    public function removeRole(User $user, $roleName)
    {
        $user->removeRole($roleName);

        return redirect()->route('users.index')
            ->with('success', "Rol '{$roleName}' removido de {$user->email}");
    }
}