<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear Permisos
        $permissions = [
            'ver sedes',
            'crear sedes',
            'editar sedes',
            'eliminar sedes',
            
            'ver areas',
            'crear areas',
            'editar areas',
            'eliminar areas',
            
            'ver tipos trabajador',
            'crear tipos trabajador',
            'editar tipos trabajador',
            'eliminar tipos trabajador',
            
            'ver horarios',
            'crear horarios',
            'editar horarios',
            'eliminar horarios',
            
            'ver trabajadores',
            'crear trabajadores',
            'editar trabajadores',
            'eliminar trabajadores',
            
            'ver marcas',
            'crear marcas',
            'editar marcas',
            'eliminar marcas',
            
            'ver maestros',
            'crear maestros',
            'editar maestros',
            'eliminar maestros',
            
            'ver reportes',
            'exportar reportes',
            'exportar trabajadores',
            'importar trabajadores',

            'ver usuarios',
            'crear usuarios',
            'editar usuarios',
            'eliminar usuarios',

            'ver roles',
            'crear roles',
            'editar roles',
            'eliminar roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Crear Roles y asignar Permisos
        $roleRRHH = Role::firstOrCreate(['name' => 'Recursos Humanos', 'guard_name' => 'web']);
        $roleRRHH->syncPermissions(Permission::all());

        $roleSuperAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $roleSuperAdmin->syncPermissions(Permission::all());

        // Crear o actualizar usuario admin
        $user = User::updateOrCreate(
            ['email' => 'admin@empresa.com'],
            [
                'name' => 'Administrador',
                'username' => 'admin',
                'password' => bcrypt('Control360.2026!'),
            ]
        );
        $user->syncRoles(['Super Admin']);
    }
}
