<?php

namespace App\Providers;

use App\Models\Movement;
use App\Policies\MovementPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Movement::class => MovementPolicy::class,
    ];
    
    public function boot(): void
    {
        //
    }
}