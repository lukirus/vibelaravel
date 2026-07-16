<?php

namespace App\Livewire\Tenants;

use App\Models\Tenant;
use Livewire\Component;

class TenantDetail extends Component
{
    public Tenant $tenant;

    public function mount(Tenant $tenant): void
    {
        if (! auth()->user()->can('tenants.manage')) {
            abort(403);
        }

        $this->tenant = $tenant;
    }

    public function render()
    {
        $usersByRole = $this->tenant->users()
            ->with('roles')
            ->get()
            ->flatMap(fn ($u) => $u->roles->pluck('name'))
            ->countBy()
            ->toArray();

        $counts = [
            'users' => $this->tenant->users()->count(),
            'active_users' => $this->tenant->users()->where('is_active', true)->count(),
            'products' => $this->tenant->products()->count(),
            'active_products' => $this->tenant->products()->where('is_active', true)->count(),
        ];

        return view('livewire.tenants.detail', [
            'usersByRole' => $usersByRole,
            'counts' => $counts,
            'recentUsers' => $this->tenant->users()->latest()->take(5)->get(),
        ])->layout('layouts.app', ['header' => 'Detail Tenant: ' . $this->tenant->name]);
    }
}
