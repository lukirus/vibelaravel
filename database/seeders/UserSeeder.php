<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $demoTenant = Tenant::where('slug', 'demo')->first();

        // Super Admin (no tenant)
        $superAdmin = User::create([
            'tenant_id' => null,
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('Password123!'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $superAdmin->assignRole('super-admin');

        // Tenant Admin
        $tenantAdmin = User::create([
            'tenant_id' => $demoTenant->id,
            'name' => 'Tenant Admin',
            'email' => 'admin@demo.test',
            'password' => Hash::make('Password123!'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $tenantAdmin->assignRole('tenant-admin');

        // Manager
        $manager = User::create([
            'tenant_id' => $demoTenant->id,
            'name' => 'Manager',
            'email' => 'manager@demo.test',
            'password' => Hash::make('Password123!'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $manager->assignRole('manager');

        // Staff
        $staff = User::create([
            'tenant_id' => $demoTenant->id,
            'name' => 'Staff',
            'email' => 'staff@demo.test',
            'password' => Hash::make('Password123!'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $staff->assignRole('staff');
    }
}
