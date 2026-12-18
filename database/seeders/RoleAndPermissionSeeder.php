<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'users.view', 'users.create', 'users.update', 'users.delete', 'roles.assign',
            'rubros.view', 'rubros.create', 'rubros.update', 'rubros.delete',
            'products.view', 'products.create', 'products.update', 'products.delete',
            'clients.view', 'clients.create', 'clients.update', 'clients.delete',
            'orders.view', 'orders.create', 'orders.update', 'orders.cancel', 'orders.confirm',
            'sales.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $owner = Role::firstOrCreate(['name' => 'owner', 'guard_name' => 'web']);
        $user = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        $admin->syncPermissions($permissions);

        $owner->syncPermissions([
            'rubros.view', 'rubros.create', 'rubros.update', 'rubros.delete',
            'products.view', 'products.create', 'products.update', 'products.delete',
            'clients.view', 'clients.create', 'clients.update', 'clients.delete',
            'orders.view', 'orders.create', 'orders.update', 'orders.cancel', 'orders.confirm',
            'sales.view',
        ]);

        $user->syncPermissions([
            'rubros.view',
            'products.view',
            'clients.view', 'clients.create', 'clients.update',
            'orders.view', 'orders.create', 'orders.update', 'orders.cancel', 'orders.confirm',
            'sales.view',
        ]);

        $adminUser = User::query()->firstOrCreate(
            ['email' => 'admin@pastaselena.local'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $adminUser->assignRole($admin);
    }
}
