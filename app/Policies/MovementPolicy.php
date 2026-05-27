<?php

namespace App\Policies;

use App\Models\Movement;
use App\Models\User;

class MovementPolicy
{
    /**
     * Determine if the user can approve a movement.
     */
    public function approve(User $user, Movement $movement): bool
    {
        // Solo usuarios con permiso 'aprobar movimiento' pueden aprobar
        return $user->can('aprobar movimiento');
    }
    
    /**
     * Determine if the user can register a movement in their warehouse.
     */
    public function register(User $user, Movement $movement): bool
    {
        // Almacenista solo puede registrar movimientos de SU propio almacén
        if ($user->hasRole('almacenista')) {
            return $user->warehouse_id === $movement->warehouse_id 
                && $user->can('registrar movimiento');
        }
        
        // Otros roles pueden si tienen el permiso
        return $user->can('registrar movimiento');
    }
    
    /**
     * Determine if the user can view the movement.
     */
    public function view(User $user, Movement $movement): bool
    {
        return $user->can('ver productos');
    }
}