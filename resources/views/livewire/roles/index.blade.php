<div>
    <div class="sm:flex sm:items-center sm:justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Role & Hak Akses</h2>
        @can('roles.create')
        <a href="{{ route('roles.create') }}" wire:navigate
           class="mt-3 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 focus:outline-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Role
        </a>
        @endcan
    </div>

    <!-- Search -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="max-w-sm">
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari nama role..."
                   class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
    </div>

    <!-- Desktop Table -->
    <div class="hidden md:block bg-white rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Permission</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($roles as $r)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ ucfirst(str_replace('-', ' ', $r->name)) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $r->users_count }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $r->permissions_count ?? $r->permissions()->count() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span @class([
                            'px-2.5 py-1 text-xs font-medium rounded-full',
                            'bg-blue-100 text-blue-800' => $r->tenant_id === null,
                            'bg-purple-100 text-purple-800' => $r->tenant_id !== null,
                        ])>
                            {{ $r->tenant_id === null ? 'Sistem' : 'Custom' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                        @can('roles.edit')
                        <a href="{{ route('roles.edit', $r) }}" wire:navigate
                           class="text-indigo-600 hover:text-indigo-900 font-medium mr-3">Edit</a>
                        @endcan
                        @can('roles.delete')
                            @if($r->tenant_id !== null)
                            <button wire:click="deleteRole({{ $r->id }})"
                                    wire:confirm="Yakin ingin menghapus role ini?"
                                    class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                            @endif
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500">Tidak ada data role.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="md:hidden space-y-3">
        @forelse($roles as $r)
        <div class="bg-white rounded-lg shadow-sm p-4">
            <div class="flex items-start justify-between mb-2">
                <h3 class="text-sm font-semibold text-gray-900">{{ ucfirst(str_replace('-', ' ', $r->name)) }}</h3>
                <span @class([
                    'px-2 py-0.5 text-xs font-medium rounded-full',
                    'bg-blue-100 text-blue-800' => $r->tenant_id === null,
                    'bg-purple-100 text-purple-800' => $r->tenant_id !== null,
                ])>
                    {{ $r->tenant_id === null ? 'Sistem' : 'Custom' }}
                </span>
            </div>
            <div class="flex items-center gap-4 text-xs text-gray-500 mb-3">
                <span>{{ $r->users_count }} user</span>
                <span>{{ $r->permissions_count ?? $r->permissions()->count() }} permission</span>
            </div>
            <div class="pt-3 border-t border-gray-100 flex gap-3">
                @can('roles.edit')
                <a href="{{ route('roles.edit', $r) }}" wire:navigate class="text-indigo-600 text-sm font-medium">Edit</a>
                @endcan
                @can('roles.delete')
                    @if($r->tenant_id !== null)
                    <button wire:click="deleteRole({{ $r->id }})"
                            wire:confirm="Yakin ingin menghapus role ini?"
                            class="text-red-600 text-sm font-medium">Hapus</button>
                    @endif
                @endcan
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow-sm p-6 text-center text-sm text-gray-500">Tidak ada data role.</div>
        @endforelse
    </div>
</div>
