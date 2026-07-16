<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('products.view');
    }

    public function view(User $user, Product $product): bool
    {
        if ($user->hasRole('super-admin')) {
            return $user->can('products.view');
        }

        return $user->can('products.view') && $product->tenant_id === $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('products.create');
    }

    public function update(User $user, Product $product): bool
    {
        if ($user->hasRole('super-admin')) {
            return $user->can('products.edit');
        }

        return $user->can('products.edit') && $product->tenant_id === $user->tenant_id;
    }

    public function delete(User $user, Product $product): bool
    {
        if ($user->hasRole('super-admin')) {
            return $user->can('products.delete');
        }

        return $user->can('products.delete') && $product->tenant_id === $user->tenant_id;
    }

    public function export(User $user): bool
    {
        return $user->can('products.export');
    }
}
