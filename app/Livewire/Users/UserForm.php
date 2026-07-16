<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Services\AuditLogger;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class UserForm extends Component
{
    public ?User $user = null;
    public string $name = '';
    public string $email = '';
    public ?string $password = null;
    public array $selectedRoles = [];
    public bool $is_active = true;
    public bool $isEditing = false;

    public function mount(?User $user = null): void
    {
        if (! auth()->user()->can('users.create') && ! auth()->user()->can('users.edit')) {
            abort(403);
        }

        if ($user?->exists) {
            $this->user = $user;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->is_active = $user->is_active;
            $this->selectedRoles = $user->roles->pluck('name')->toArray();
            $this->isEditing = true;
        }
    }

    protected function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'selectedRoles' => 'required|array|min:1',
            'is_active' => 'boolean',
        ];

        if ($this->user) {
            $rules['email'] = 'required|email|unique:users,email,' . $this->user->id;
            $rules['password'] = 'nullable|string|min:10';
        } else {
            $rules['email'] = 'required|email|unique:users,email';
            $rules['password'] = 'required|string|min:10';
        }

        return $rules;
    }

    public function save(): void
    {
        $this->validate();

        // Prevent privilege escalation
        if (! auth()->user()->hasRole('super-admin') && in_array('super-admin', $this->selectedRoles)) {
            abort(403, 'Anda tidak dapat menetapkan role super-admin.');
        }

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'is_active' => $this->is_active,
        ];

        if ($this->user) {
            if ($this->password) {
                $data['password'] = bcrypt($this->password);
            }

            $oldRoles = $this->user->roles->pluck('name')->toArray();
            $this->user->update($data);
            $this->user->syncRoles($this->selectedRoles);

            AuditLogger::log('user_update', User::class, $this->user->id, [
                'roles' => $oldRoles,
            ], [
                'roles' => $this->selectedRoles,
            ]);

            session()->flash('status', 'Pengguna berhasil diperbarui.');
        } else {
            $data['password'] = bcrypt($this->password);
            $data['tenant_id'] = auth()->user()->tenant_id;
            $data['email_verified_at'] = now();

            $user = User::create($data);
            $user->syncRoles($this->selectedRoles);

            AuditLogger::log('user_create', User::class, $user->id, null, [
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $this->selectedRoles,
            ]);

            session()->flash('status', 'Pengguna baru berhasil dibuat.');
        }

        $this->redirect(route('users.index'), navigate: true);
    }

    public function render()
    {
        $loggedInUser = auth()->user();

        $roles = Role::when(! $loggedInUser->hasRole('super-admin'), function ($q) {
                $q->whereNull('tenant_id')->where('name', '!=', 'super-admin');
            })
            ->orderBy('name')
            ->get();

        return view('livewire.users.form', [
            'roles' => $roles,
        ])->layout('layouts.app', [
            'header' => $this->isEditing ? 'Edit Pengguna' : 'Tambah Pengguna',
        ]);
    }
}
