<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form wire:submit="save">
            <!-- Name -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Tenant</label>
                <input type="text" id="name" wire:model="name"
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-300 @enderror">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Slug -->
            <div class="mb-4">
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                <input type="text" id="slug" wire:model="slug"
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('slug') border-red-300 @enderror">
                @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Status -->
            <div class="mb-4">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" wire:model="is_active"
                           class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm text-gray-700">Tenant Aktif</span>
                </label>
            </div>

            @if(!$isEditing)
            <!-- Admin Name -->
            <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">Akun Admin Tenant</h3>
                <div class="mb-3">
                    <label for="admin_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Admin</label>
                    <input type="text" id="admin_name" wire:model="admin_name"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('admin_name') border-red-300 @enderror">
                    @error('admin_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="admin_email" class="block text-sm font-medium text-gray-700 mb-1">Email Admin</label>
                    <input type="email" id="admin_email" wire:model="admin_email"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('admin_email') border-red-300 @enderror">
                    @error('admin_email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
            @endif

            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 focus:outline-none">
                    {{ $isEditing ? 'Simpan Perubahan' : 'Buat Tenant' }}
                </button>
                <a href="{{ route('tenants.index') }}" wire:navigate
                   class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 focus:outline-none">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
