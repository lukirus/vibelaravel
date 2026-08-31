<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'parent_id' => null,
                'label' => 'Dashboard',
                'route_name' => 'dashboard',
                'icon' => 'heroicon-o-home',
                'permission_name' => 'dashboard.view',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'parent_id' => null,
                'label' => 'Produk',
                'route_name' => 'products.index',
                'icon' => 'heroicon-o-shopping-bag',
                'permission_name' => 'products.view',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'parent_id' => null,
                'label' => 'News',
                'route_name' => 'news.index',
                'icon' => 'heroicon-o-newspaper',
                'permission_name' => 'news.view',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'parent_id' => null,
                'label' => 'Pengguna',
                'route_name' => 'users.index',
                'icon' => 'heroicon-o-users',
                'permission_name' => 'users.view',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'parent_id' => null,
                'label' => 'Role & Hak Akses',
                'route_name' => 'roles.index',
                'icon' => 'heroicon-o-shield-check',
                'permission_name' => 'roles.view',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'parent_id' => null,
                'label' => 'Kelola Tenant',
                'route_name' => 'tenants.index',
                'icon' => 'heroicon-o-building-office-2',
                'permission_name' => 'tenants.manage',
                'order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::firstOrCreate(['route_name' => $menu['route_name']], $menu);
        }
    }
}
