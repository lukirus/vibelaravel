<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form wire:submit="save">
            <!-- Name -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Role</label>
                <input type="text" id="name" wire:model="name"
                       @if($isEditing && $isDefaultRole && !auth()->user()->hasRole('super-admin')) disabled @endif
                       class="w-full max-w-md rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-300 @enderror"
                       placeholder="Contoh: finance-manager">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                @if($isEditing && $isDefaultRole)
                    <p class="mt-1 text-xs text-gray-500">Role default sistem tidak dapat diubah namanya.</p>
                @endif
            </div>

            <!-- Permission Matrix -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-3">Hak Akses (Permissions)</label>
                <p class="text-xs text-gray-500 mb-4">Centang permission yang ingin diberikan ke role ini.</p>

                <div class="space-y-6">
                    @foreach($permissionGroups as $module => $perms)
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                            <h4 class="text-sm font-semibold text-gray-800 uppercase">{{ $module }}</h4>
                        </div>
                        <div class="p-4">
                            <div class="flex flex-wrap gap-4">
                                @foreach($perms as $perm)
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" wire:model="selectedPermissions" value="{{ $perm['name'] }}"
                                           class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-sm text-gray-700">{{ $perm['label'] }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 focus:outline-none">
                    {{ $isEditing ? 'Simpan Perubahan' : 'Buat Role' }}
                </button>
                <a href="{{ route('roles.index') }}" wire:navigate
                   class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 focus:outline-none">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
