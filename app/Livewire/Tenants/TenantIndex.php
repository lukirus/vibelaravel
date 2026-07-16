<?php

namespace App\Livewire\Tenants;

use App\Models\Tenant;
use App\Services\AuditLogger;
use Livewire\Component;
use Livewire\WithPagination;

class TenantIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';

    public function mount(): void
    {
        if (! auth()->user()->can('tenants.manage')) {
            abort(403);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function toggleStatus(Tenant $tenant): void
    {
        if (! auth()->user()->can('tenants.manage')) {
            abort(403);
        }

        $tenant->update(['is_active' => ! $tenant->is_active]);

        $action = $tenant->is_active ? 'activate' : 'deactivate';
        AuditLogger::log("tenant_{$action}", Tenant::class, $tenant->id);

        session()->flash('status', "Tenant '{$tenant->name}' berhasil " . ($tenant->is_active ? 'diaktifkan' : 'dinonaktifkan') . '.');
    }

    public function render()
    {
        $tenants = Tenant::query()
            ->withCount('users')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('slug', 'like', "%{$this->search}%"))
            ->when($this->statusFilter !== '', fn ($q) => $q->where('is_active', $this->statusFilter === 'active'))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.tenants.index', [
            'tenants' => $tenants,
        ])->layout('layouts.app', ['header' => 'Kelola Tenant']);
    }
}
