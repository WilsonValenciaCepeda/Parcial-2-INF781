<?php

use App\Http\Controllers\MovementController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Productos
    Route::resource('products', ProductController::class);
    Route::post('/products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
    
    // Roles
    Route::resource('roles', RoleController::class)->middleware('permission:gestionar roles');
    
    // Usuarios (asignar roles)
    Route::get('/users', [UserController::class, 'index'])->name('users.index')->middleware('permission:gestionar roles');
    Route::post('/users/{user}/assign-role', [UserController::class, 'assignRole'])->name('users.assignRole')->middleware('permission:gestionar roles');
    Route::delete('/users/{user}/remove-role/{roleName}', [UserController::class, 'removeRole'])->name('users.removeRole')->middleware('permission:gestionar roles');
    
    // ========== NUEVAS RUTAS DE MOVIMIENTOS ==========
    Route::resource('movements', MovementController::class)->only(['index', 'create', 'store']);
    Route::post('/movements/{movement}/approve', [MovementController::class, 'approve'])->name('movements.approve');
});