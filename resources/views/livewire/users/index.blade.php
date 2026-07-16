<div>
    <div class="sm:flex sm:items-center sm:justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Kelola Pengguna</h2>
        @can('users.create')
        <a href="{{ route('users.create') }}" wire:navigate
           class="mt-3 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 focus:outline-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Pengguna
        </a>
        @endcan
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau email..."
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <select wire:model.live="roleFilter" class="rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                @endforeach
            </select>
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Login Terakhir</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($users as $u)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $u->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $u->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @foreach($u->roles as $role)
                            <span class="inline-block px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded-full text-xs font-medium">{{ $role->name }}</span>
                        @endforeach
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($u->id !== auth()->id())
                        <button wire:click="toggleStatus({{ $u->id }})"
                                wire:confirm="Yakin ingin {{ $u->is_active ? 'menonaktifkan' : 'mengaktifkan' }} pengguna ini?"
                                @class([
                                    'px-2.5 py-1 text-xs font-medium rounded-full cursor-pointer',
                                    'bg-green-100 text-green-800' => $u->is_active,
                                    'bg-red-100 text-red-800' => !$u->is_active,
                                ])>
                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                        </button>
                        @else
                            <span class="px-2.5 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Aktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $u->last_login_at ? $u->last_login_at->diffForHumans() : '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                        @can('users.edit')
                        <a href="{{ route('users.edit', $u) }}" wire:navigate
                           class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</a>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">Tidak ada data pengguna.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="md:hidden space-y-3">
        @forelse($users as $u)
        <div class="bg-white rounded-lg shadow-sm p-4">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">{{ $u->name }}</h3>
                    <p class="text-xs text-gray-500">{{ $u->email }}</p>
                </div>
                @if($u->id !== auth()->id())
                <button wire:click="toggleStatus({{ $u->id }})"
                        wire:confirm="Yakin ingin mengubah status pengguna ini?"
                        @class([
                            'px-2 py-0.5 text-xs font-medium rounded-full',
                            'bg-green-100 text-green-800' => $u->is_active,
                            'bg-red-100 text-red-800' => !$u->is_active,
                        ])>
                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                </button>
                @endif
            </div>
            <div class="flex flex-wrap gap-1 mb-2">
                @foreach($u->roles as $role)
                    <span class="inline-block px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded-full text-xs font-medium">{{ $role->name }}</span>
                @endforeach
            </div>
            <div class="flex items-center justify-between text-xs text-gray-500">
                <span>Login: {{ $u->last_login_at ? $u->last_login_at->diffForHumans() : '-' }}</span>
                @can('users.edit')
                <a href="{{ route('users.edit', $u) }}" wire:navigate class="text-indigo-600 font-medium">Edit</a>
                @endcan
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow-sm p-6 text-center text-sm text-gray-500">Tidak ada data pengguna.</div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
</div>
