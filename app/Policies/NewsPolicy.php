<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;

class NewsPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('news.view');
    }

    public function view(User $user, News $news): bool
    {
        if ($user->hasRole('super-admin')) {
            return $user->can('news.view');
        }

        return $user->can('news.view') && $news->tenant_id === $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('news.create');
    }

    public function update(User $user, News $news): bool
    {
        if ($user->hasRole('super-admin')) {
            return $user->can('news.edit');
        }

        return $user->can('news.edit') && $news->tenant_id === $user->tenant_id;
    }

    public function delete(User $user, News $news): bool
    {
        if ($user->hasRole('super-admin')) {
            return $user->can('news.delete');
        }

        return $user->can('news.delete') && $news->tenant_id === $user->tenant_id;
    }
}
