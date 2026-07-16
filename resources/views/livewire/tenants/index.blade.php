<div>
    <div class="sm:flex sm:items-center sm:justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Kelola Tenant</h2>
        @can('tenants.manage')
        <a href="{{ route('tenants.create') }}" wire:navigate
           class="mt-3 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 focus:outline-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Tenant
        </a>
        @endcan
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau slug tenant..."
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <select wire:model.live="statusFilter" class="rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua Status</option>
                <option value="active">Aktif</option>
                <option value="inactive">Nonaktif</option>
            </select>
        </div>
    </div>

    <!-- Desktop Table -->
    <div class="hidden md:block bg-white rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($tenants as $tenant)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        <a href="{{ route('tenants.show', $tenant) }}" wire:navigate class="text-indigo-600 hover:text-indigo-900">
                            {{ $tenant->name }}
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $tenant->slug }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $tenant->users_count }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button wire:click="toggleStatus({{ $tenant->id }})"
                                wire:confirm="Yakin ingin {{ $tenant->is_active ? 'menonaktifkan' : 'mengaktifkan' }} tenant ini?"
                                @class([
                                    'px-2.5 py-1 text-xs font-medium rounded-full cursor-pointer',
                                    'bg-green-100 text-green-800' => $tenant->is_active,
                                    'bg-red-100 text-red-800' => !$tenant->is_active,
                                ])>
                            {{ $tenant->is_active ? 'Aktif' : 'Nonaktif' }}
                        </button>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $tenant->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                        <a href="{{ route('tenants.show', $tenant) }}" wire:navigate
                           class="text-gray-600 hover:text-gray-900 font-medium mr-3">Detail</a>
                        <a href="{{ route('tenants.edit', $tenant) }}" wire:navigate
                           class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">Tidak ada data tenant.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="md:hidden space-y-3">
        @forelse($tenants as $tenant)
        <div class="bg-white rounded-lg shadow-sm p-4">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">{{ $tenant->name }}</h3>
                    <p class="text-xs text-gray-500">{{ $tenant->slug }}</p>
                </div>
                <button wire:click="toggleStatus({{ $tenant->id }})"
                        wire:confirm="Yakin ingin mengubah status tenant ini?"
                        @class([
                            'px-2 py-0.5 text-xs font-medium rounded-full',
                            'bg-green-100 text-green-800' => $tenant->is_active,
                            'bg-red-100 text-red-800' => !$tenant->is_active,
                        ])>
                    {{ $tenant->is_active ? 'Aktif' : 'Nonaktif' }}
                </button>
            </div>
            <div class="flex items-center justify-between text-xs text-gray-500">
                <span>{{ $tenant->users_count }} user</span>
                <span>{{ $tenant->created_at->format('d M Y') }}</span>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-100 flex gap-3">
                <a href="{{ route('tenants.show', $tenant) }}" wire:navigate
                   class="text-gray-600 hover:text-gray-900 text-sm font-medium">Detail</a>
                <a href="{{ route('tenants.edit', $tenant) }}" wire:navigate
                   class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit</a>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow-sm p-6 text-center text-sm text-gray-500">Tidak ada data tenant.</div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $tenants->links() }}
    </div>
</div>
