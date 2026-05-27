<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $webPermissions = [
            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'registrar movimiento',
            'aprobar movimiento',
            'gestionar roles',
        ];
        
        foreach ($webPermissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }
        
        // Roles guard web
        $admin = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $supervisor = Role::create(['name' => 'supervisor', 'guard_name' => 'web']);
        $almacenista = Role::create(['name' => 'almacenista', 'guard_name' => 'web']);
        
        // Asignar permisos a roles web
        $admin->givePermissionTo([
            'ver productos', 'crear productos', 'editar productos', 
            'eliminar productos', 'registrar movimiento', 'aprobar movimiento', 'gestionar roles'
        ]);
        
        $supervisor->givePermissionTo([
            'ver productos', 'editar productos', 'aprobar movimiento'
        ]);
        
        $almacenista->givePermissionTo([
            'ver productos', 'registrar movimiento'
        ]);
        
        
        $apiPermissions = [
            'ver productos',
            'confirmar entrega',
        ];
        
        foreach ($apiPermissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'api']);
        }
        
        // Roles guard api
        $repartidor = Role::create(['name' => 'repartidor', 'guard_name' => 'api']);
        $repartidor->givePermissionTo(['ver productos', 'confirmar entrega']);
        
        
        // Crear usuario admin (web)
        $adminUser = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
        $adminUser->assignRole($admin);
        
        // Crear usuario supervisor (web)
        $supervisorUser = User::create([
            'name' => 'Supervisor User',
            'email' => 'supervisor@example.com',
            'password' => bcrypt('password'),
        ]);
        $supervisorUser->assignRole($supervisor);
        
        // Crear usuario almacenista (web)
        $almacenistaUser = User::create([
            'name' => 'Almacenista User',
            'email' => 'almacenista@example.com',
            'password' => bcrypt('password'),
        ]);
        $almacenistaUser->assignRole($almacenista);
        
        // Crear usuario repartidor (api) - se usará con token
        $repartidorUser = User::create([
            'name' => 'Repartidor User',
            'email' => 'repartidor@example.com',
            'password' => bcrypt('password'),
        ]);
        $repartidorUser->assignRole($repartidor);
        
        $this->command->info('Roles y permisos creados exitosamente!');
        $this->command->info('Usuarios de prueba:');
        $this->command->info('  admin@example.com / password (admin)');
        $this->command->info('  supervisor@example.com / password (supervisor)');
        $this->command->info('  almacenista@example.com / password (almacenista)');
        $this->command->info('  repartidor@example.com / password (repartidor)');
    }
}