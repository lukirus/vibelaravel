<?php

namespace App\Policies;

use App\Models\User;
use Spatie\Permission\Models\Role;

class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('roles.view');
    }

    public function view(User $user, Role $role): bool
    {
        if ($user->hasRole('super-admin')) {
            return $user->can('roles.view');
        }

        return $user->can('roles.view') && ($role->tenant_id === $user->tenant_id || $role->tenant_id === null);
    }

    public function create(User $user): bool
    {
        return $user->can('roles.create');
    }

    public function update(User $user, Role $role): bool
    {
        // Protect default roles from being edited by non-super-admin
        if (! $user->hasRole('super-admin') && $role->tenant_id === null) {
            return false;
        }

        if ($user->hasRole('super-admin')) {
            return $user->can('roles.edit');
        }

        return $user->can('roles.edit') && $role->tenant_id === $user->tenant_id;
    }

    public function delete(User $user, Role $role): bool
    {
        // Default roles cannot be deleted
        if ($role->tenant_id === null) {
            return false;
        }

        // Cannot delete role if still used by active users
        if ($role->users()->where('is_active', true)->count() > 0) {
            return false;
        }

        if ($user->hasRole('super-admin')) {
            return $user->can('roles.delete');
        }

        return $user->can('roles.delete') && $role->tenant_id === $user->tenant_id;
    }
}
