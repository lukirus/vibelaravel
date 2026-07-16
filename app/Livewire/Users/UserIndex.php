<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Services\AuditLogger;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class UserIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';
    public string $statusFilter = '';

    public function mount(): void
    {
        if (! auth()->user()->can('users.view')) {
            abort(403);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function toggleStatus(User $user): void
    {
        if (! auth()->user()->can('users.edit')) {
            abort(403);
        }

        // Prevent deactivating self
        if ($user->id === auth()->id()) {
            session()->flash('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
            return;
        }

        // Prevent privilege escalation check
        if (! auth()->user()->hasRole('super-admin') && $user->hasRole('super-admin')) {
            abort(403);
        }

        $user->update(['is_active' => ! $user->is_active]);

        $action = $user->is_active ? 'activate' : 'deactivate';
        AuditLogger::log("user_{$action}", User::class, $user->id);

        session()->flash('status', "Pengguna '{$user->name}' berhasil " . ($user->is_active ? 'diaktifkan' : 'dinonaktifkan') . '.');
    }

    public function render()
    {
        $user = auth()->user();

        $users = User::query()
            ->with('roles')
            ->when(! $user->hasRole('super-admin'), fn ($q) => $q->where('tenant_id', $user->tenant_id))
            ->when($this->search, fn ($q) => $q->where(function ($sq) {
                $sq->where('name', 'like', "%{$this->search}%")
                   ->orWhere('email', 'like', "%{$this->search}%");
            }))
            ->when($this->roleFilter, fn ($q) => $q->whereHas('roles', fn ($rq) => $rq->where('name', $this->roleFilter)))
            ->when($this->statusFilter !== '', fn ($q) => $q->where('is_active', $this->statusFilter === 'active'))
            ->orderBy('name')
            ->paginate(10);

        $roles = Role::when(! $user->hasRole('super-admin'), fn ($q) => $q->whereNull('tenant_id'))
            ->orderBy('name')->get();

        return view('livewire.users.index', [
            'users' => $users,
            'roles' => $roles,
        ])->layout('layouts.app', ['header' => 'Kelola Pengguna']);
    }
}
