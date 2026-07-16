<?php

namespace App\Livewire\Roles;

use App\Services\AuditLogger;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleForm extends Component
{
    public ?Role $role = null;
    public string $name = '';
    public array $selectedPermissions = [];
    public bool $isEditing = false;
    public bool $isDefaultRole = false;

    // Permission groups for the matrix
    public array $permissionGroups = [];

    public function mount(?Role $role = null): void
    {
        if (! auth()->user()->can('roles.create') && ! auth()->user()->can('roles.edit')) {
            abort(403);
        }

        if ($role?->exists) {
            $this->role = $role;
            $this->name = $role->name;
            $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
            $this->isEditing = true;
            $this->isDefaultRole = $role->tenant_id === null;
        }

        // Build permission groups
        $this->buildPermissionGroups();
    }

    protected function buildPermissionGroups(): void
    {
        $permissions = Permission::orderBy('name')->get();
        $groups = [];

        foreach ($permissions as $permission) {
            $parts = explode('.', $permission->name);
            $module = $parts[0] ?? 'other';
            $action = $parts[1] ?? '';

            $groups[$module][] = [
                'name' => $permission->name,
                'label' => ucfirst($action),
            ];
        }

        $this->permissionGroups = $groups;
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:roles,name' . ($this->role ? ',' . $this->role->id : ''),
            'selectedPermissions' => 'array',
        ];
    }

    public function save(): void
    {
        $this->validate();

        // Protect default roles from renaming
        if ($this->isEditing && $this->isDefaultRole && ! auth()->user()->hasRole('super-admin')) {
            abort(403, 'Anda tidak dapat mengubah role default sistem.');
        }

        if ($this->role) {
            $oldPermissions = $this->role->permissions->pluck('name')->toArray();
            $this->role->update(['name' => $this->name]);
            $this->role->syncPermissions($this->selectedPermissions);

            AuditLogger::log('role_update', Role::class, $this->role->id, [
                'permissions' => $oldPermissions,
            ], [
                'permissions' => $this->selectedPermissions,
            ]);

            session()->flash('status', 'Role berhasil diperbarui.');
        } else {
            $role = Role::create([
                'name' => $this->name,
                'tenant_id' => auth()->user()->tenant_id,
            ]);
            $role->syncPermissions($this->selectedPermissions);

            AuditLogger::log('role_create', Role::class, $role->id, null, [
                'name' => $role->name,
                'permissions' => $this->selectedPermissions,
            ]);

            session()->flash('status', 'Role baru berhasil dibuat.');
        }

        $this->redirect(route('roles.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.roles.form')->layout('layouts.app', [
            'header' => $this->isEditing ? 'Edit Role' : 'Tambah Role',
        ]);
    }
}
