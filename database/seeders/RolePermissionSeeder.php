<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Products
            'products.view',
            'products.create',
            'products.edit',
            'products.delete',
            'products.export',
            // News
            'news.view',
            'news.create',
            'news.edit',
            'news.delete',
            // Users
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            // Roles
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
            // Tenants
            'tenants.manage',
            // Dashboard
            'dashboard.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create default roles (global, tenant_id = null)
        $superAdmin = Role::create(['name' => 'super-admin', 'tenant_id' => null]);
        $superAdmin->givePermissionTo(Permission::all());

        $tenantAdmin = Role::create(['name' => 'tenant-admin', 'tenant_id' => null]);
        $tenantAdmin->givePermissionTo([
            'dashboard.view',
            'products.view', 'products.create', 'products.edit', 'products.delete', 'products.export',
            'news.view', 'news.create', 'news.edit', 'news.delete',
            'users.view', 'users.create', 'users.edit', 'users.delete',
            'roles.view', 'roles.create', 'roles.edit', 'roles.delete',
        ]);

        $manager = Role::create(['name' => 'manager', 'tenant_id' => null]);
        $manager->givePermissionTo([
            'dashboard.view',
            'products.view', 'products.create', 'products.edit', 'products.export',
            'news.view', 'news.create', 'news.edit',
        ]);

        $staff = Role::create(['name' => 'staff', 'tenant_id' => null]);
        $staff->givePermissionTo([
            'dashboard.view',
            'products.view', 'products.create',
            'news.view',
        ]);
    }
}
