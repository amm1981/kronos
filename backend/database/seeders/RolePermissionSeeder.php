<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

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
            'importar marcas',
            'exportar marcas',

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

        $adminEmail = env('ADMIN_EMAIL');
        $adminUsername = env('ADMIN_USERNAME');
        $adminPassword = env('ADMIN_PASSWORD');

        if (App::isProduction() && (! $adminEmail || ! $adminUsername || ! $adminPassword)) {
            throw new \RuntimeException('Define ADMIN_EMAIL, ADMIN_USERNAME y ADMIN_PASSWORD antes de ejecutar seeders en producción.');
        }

        if ($adminEmail && $adminUsername && $adminPassword) {
            $user = User::updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => env('ADMIN_NAME', 'Administrador'),
                    'username' => $adminUsername,
                    'password' => bcrypt($adminPassword),
                ]
            );
            $user->syncRoles(['Super Admin']);
        }
    }
}
