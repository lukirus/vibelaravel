<?php

namespace App\Livewire\Roles;

use App\Services\AuditLogger;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class RoleIndex extends Component
{
    public string $search = '';

    public function mount(): void
    {
        if (! auth()->user()->can('roles.view')) {
            abort(403);
        }
    }

    public function deleteRole(Role $role): void
    {
        if (! auth()->user()->can('roles.delete')) {
            abort(403);
        }

        // Cannot delete default global roles
        if ($role->tenant_id === null) {
            session()->flash('error', 'Role default sistem tidak dapat dihapus.');
            return;
        }

        // Cannot delete role with active users
        if ($role->users()->where('is_active', true)->count() > 0) {
            session()->flash('error', 'Role tidak dapat dihapus karena masih digunakan oleh pengguna aktif.');
            return;
        }

        AuditLogger::log('role_delete', Role::class, $role->id, ['name' => $role->name]);
        $role->delete();

        session()->flash('status', "Role '{$role->name}' berhasil dihapus.");
    }

    public function render()
    {
        $user = auth()->user();

        $roles = Role::query()
            ->withCount(['users' => fn ($q) => $q->where('is_active', true)])
            ->when(! $user->hasRole('super-admin'), fn ($q) => $q->where(function ($sq) use ($user) {
                $sq->where('tenant_id', $user->tenant_id)
                   ->orWhereNull('tenant_id');
            }))
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->get();

        return view('livewire.roles.index', [
            'roles' => $roles,
        ])->layout('layouts.app', ['header' => 'Role & Hak Akses']);
    }
}
