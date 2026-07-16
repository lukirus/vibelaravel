<?php

namespace App\Services;

use App\Models\Menu;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    /**
     * Get menus filtered by user permissions, with parent-child structure.
     */
    public static function getMenus(): array
    {
        $user = auth()->user();

        if (! $user) {
            return [];
        }

        $cacheKey = 'menus_user_' . $user->id . '_' . md5(serialize($user->getAllPermissions()->pluck('name')));

        return Cache::remember($cacheKey, now()->addHours(1), function () use ($user) {
            $menus = Menu::where('is_active', true)
                ->orderBy('order')
                ->get();

            // Filter by permission
            $filtered = $menus->filter(function ($menu) use ($user) {
                if (empty($menu->permission_name)) {
                    return true;
                }
                return $user->can($menu->permission_name);
            });

            // Build tree structure
            return self::buildTree($filtered);
        });
    }

    /**
     * Invalidate cache for a specific user.
     */
    public static function clearCache(int $userId): void
    {
        Cache::forget('menus_user_' . $userId);
    }

    /**
     * Build parent-child tree from flat collection.
     */
    protected static function buildTree($menus, $parentId = null): array
    {
        $branch = [];

        foreach ($menus as $menu) {
            if ($menu->parent_id === $parentId) {
                $children = self::buildTree($menus, $menu->id);
                $item = [
                    'id' => $menu->id,
                    'label' => $menu->label,
                    'route_name' => $menu->route_name,
                    'icon' => $menu->icon,
                    'children' => $children,
                ];
                $branch[] = $item;
            }
        }

        return $branch;
    }
}
