<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('users.view');
    }

    public function view(User $user, User $model): bool
    {
        if ($user->hasRole('super-admin')) {
            return $user->can('users.view');
        }

        return $user->can('users.view') && $model->tenant_id === $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('users.create');
    }

    public function update(User $user, User $model): bool
    {
        // Cannot update own account
        if ($user->id === $model->id) {
            return false;
        }

        // Prevent privilege escalation: tenant-admin cannot assign super-admin role
        if (! $user->hasRole('super-admin') && $model->hasRole('super-admin')) {
            return false;
        }

        if ($user->hasRole('super-admin')) {
            return $user->can('users.edit');
        }

        return $user->can('users.edit') && $model->tenant_id === $user->tenant_id;
    }

    public function delete(User $user, User $model): bool
    {
        // Cannot delete own account
        if ($user->id === $model->id) {
            return false;
        }

        if ($user->hasRole('super-admin')) {
            return $user->can('users.delete');
        }

        return $user->can('users.delete') && $model->tenant_id === $user->tenant_id;
    }
}
