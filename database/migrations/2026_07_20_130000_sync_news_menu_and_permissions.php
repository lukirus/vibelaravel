<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Backfills the News permissions/menu entry for installations that were
     * seeded before the News module existed, so the menu shows up and the
     * permissions are assignable from Role & Hak Akses settings.
     */
    public function up(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $newsPermissions = ['news.view', 'news.create', 'news.edit', 'news.delete'];

        foreach ($newsPermissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $rolePermissions = [
            'super-admin' => $newsPermissions,
            'tenant-admin' => $newsPermissions,
            'manager' => ['news.view', 'news.create', 'news.edit'],
            'staff' => ['news.view'],
        ];

        foreach ($rolePermissions as $roleName => $names) {
            $role = Role::where('name', $roleName)->whereNull('tenant_id')->first();
            if ($role) {
                $role->givePermissionTo($names);
            }
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Make room in the ordering for the News menu (order 3), shifting
        // the items that come after it, then insert it if missing.
        DB::table('menus')
            ->where('order', '>=', 3)
            ->where('route_name', '!=', 'news.index')
            ->increment('order');

        if (! DB::table('menus')->where('route_name', 'news.index')->exists()) {
            DB::table('menus')->insert([
                'parent_id' => null,
                'label' => 'News',
                'route_name' => 'news.index',
                'icon' => 'heroicon-o-newspaper',
                'permission_name' => 'news.view',
                'order' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('menus')->where('route_name', 'news.index')->delete();
    }
};
