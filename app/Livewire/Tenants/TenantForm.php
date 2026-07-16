<?php

namespace App\Livewire\Tenants;

use App\Models\Tenant;
use App\Models\User;
use App\Services\AuditLogger;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TenantForm extends Component
{
    public ?Tenant $tenant = null;
    public string $name = '';
    public string $slug = '';
    public bool $is_active = true;
    public string $admin_name = '';
    public string $admin_email = '';
    public bool $isEditing = false;

    public function mount(?Tenant $tenant = null): void
    {
        if (! auth()->user()->can('tenants.manage')) {
            abort(403);
        }

        if ($tenant->exists) {
            $this->tenant = $tenant;
            $this->name = $tenant->name;
            $this->slug = $tenant->slug;
            $this->is_active = $tenant->is_active;
            $this->isEditing = true;
        }
    }

    protected function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:tenants,slug' . ($this->tenant ? ',' . $this->tenant->id : ''),
            'is_active' => 'boolean',
        ];

        if (! $this->isEditing) {
            $rules['admin_name'] = 'required|string|max:255';
            $rules['admin_email'] = 'required|email|max:255';
        }

        return $rules;
    }

    public function updatedName(): void
    {
        if (! $this->isEditing) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function save(): void
    {
        $this->validate();

        if ($this->tenant) {
            $this->tenant->update([
                'name' => $this->name,
                'slug' => $this->slug,
                'is_active' => $this->is_active,
            ]);
            AuditLogger::log('tenant_update', Tenant::class, $this->tenant->id);
            session()->flash('status', 'Tenant berhasil diperbarui.');
        } else {
            $tenant = Tenant::create([
                'name' => $this->name,
                'slug' => $this->slug,
                'is_active' => $this->is_active,
            ]);

            // Create initial tenant admin
            $user = User::create([
                'tenant_id' => $tenant->id,
                'name' => $this->admin_name,
                'email' => $this->admin_email,
                'password' => Hash::make('Password123!'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
            $user->assignRole('tenant-admin');

            AuditLogger::log('tenant_create', Tenant::class, $tenant->id);
            session()->flash('status', 'Tenant baru berhasil dibuat beserta akun admin.');
        }

        $this->redirect(route('tenants.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.tenants.form')->layout('layouts.app', [
            'header' => $this->isEditing ? 'Edit Tenant' : 'Tambah Tenant',
        ]);
    }
}
