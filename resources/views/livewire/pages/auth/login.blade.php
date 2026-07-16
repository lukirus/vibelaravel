<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();
        $this->form->authenticate();
        Session::regenerate();
        $this->redirect(route('dashboard', absolute: false));
    }

    public function fillDemo(string $email): void
    {
        $this->form->email = $email;
        $this->form->password = 'Password123!';
    }
}; ?>

<div>
    <h2 class="text-xl font-extrabold text-gray-900 tracking-tight mb-1">Masuk</h2>
    <p class="text-sm text-gray-500 mb-6">Lanjutkan ke dashboard Anda.</p>

    {{-- Session status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Errors --}}
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Form --}}
    <form wire:submit="login" class="space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input wire:model="form.email" id="email" type="email" required autofocus autocomplete="username"
                   placeholder="nama@perusahaan.com"
                   class="block w-full px-3.5 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition bg-gray-50 focus:bg-white @error('form.email') border-red-300 @enderror">
            <x-input-error :messages="$errors->get('form.email')" class="mt-1" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input wire:model="form.password" id="password" type="password" required autocomplete="current-password"
                   placeholder="••••••••••"
                   class="block w-full px-3.5 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition bg-gray-50 focus:bg-white @error('form.password') border-red-300 @enderror">
            <x-input-error :messages="$errors->get('form.password')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember" class="flex items-center gap-2 cursor-pointer">
                <input wire:model="form.remember" id="remember" type="checkbox"
                       class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <span class="text-sm text-gray-600">Ingat saya</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" wire:navigate class="text-sm font-medium text-indigo-600 hover:text-indigo-700">Lupa?</a>
            @endif
        </div>

        <button type="submit"
                class="w-full py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-lg transition shadow-md shadow-indigo-600/20">
            Masuk
        </button>
    </form>

    {{-- Demo accounts --}}
    <div class="mt-6 pt-5 border-t border-gray-100">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Coba akun demo</p>

        <div class="grid grid-cols-2 gap-2">
            @foreach([
                ['Super Admin', 'superadmin@example.com', 'bg-indigo-50 border-indigo-200 text-indigo-700 hover:bg-indigo-100'],
                ['Tenant Admin', 'admin@demo.test', 'bg-emerald-50 border-emerald-200 text-emerald-700 hover:bg-emerald-100'],
                ['Manager', 'manager@demo.test', 'bg-amber-50 border-amber-200 text-amber-700 hover:bg-amber-100'],
                ['Staff', 'staff@demo.test', 'bg-purple-50 border-purple-200 text-purple-700 hover:bg-purple-100'],
            ] as $a)
            <button type="button" wire:click="fillDemo('{{ $a[1] }}')"
                    class="text-left px-3 py-2 rounded-lg border text-xs font-semibold transition {{ $a[2] }}">
                <span class="block truncate">{{ $a[0] }}</span>
                <span class="block text-[10px] opacity-60 font-normal truncate">{{ $a[1] }}</span>
            </button>
            @endforeach
        </div>

        <p class="mt-2 text-[10px] text-gray-400 text-center">Password: <code class="bg-gray-100 px-1 rounded font-mono">Password123!</code></p>
    </div>
</div>
