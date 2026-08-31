<div>
    <div class="sm:flex sm:items-center sm:justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900">News</h2>
        <div class="flex items-center gap-3 mt-3 sm:mt-0">
            @can('news.create')
            <a href="{{ route('news.create') }}" wire:navigate
               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Berita
            </a>
            @endcan
        </div>
    </div>

    @if (session('status'))
        <div class="mb-6 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    <!-- Search & Filter -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari judul atau pengirim..."
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <select wire:model.live="statusFilter" class="rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua Status</option>
                <option value="active">Tampil</option>
                <option value="inactive">Sembunyi</option>
            </select>
        </div>
    </div>

    <!-- Desktop Table -->
    <div class="hidden md:block bg-white rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" wire:click="sortBy('title')">
                        <span class="flex items-center gap-1">
                            Judul
                            @if($sortField === 'title')
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                </svg>
                            @endif
                        </span>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" wire:click="sortBy('news_date')">
                        <span class="flex items-center gap-1">
                            Tanggal
                            @if($sortField === 'news_date')
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                </svg>
                            @endif
                        </span>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" wire:click="sortBy('sender')">
                        <span class="flex items-center gap-1">
                            Pengirim
                            @if($sortField === 'sender')
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                </svg>
                            @endif
                        </span>
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($news as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->title }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->news_date->format('d-m-Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->sender }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @can('news.edit')
                        <button wire:click="toggleStatus({{ $item->id }})" @class([
                            'px-2 py-0.5 text-xs font-medium rounded-full',
                            'bg-green-100 text-green-800' => $item->is_active,
                            'bg-red-100 text-red-800' => !$item->is_active,
                        ])>{{ $item->is_active ? 'Tampil' : 'Sembunyi' }}</button>
                        @else
                        <span @class([
                            'px-2 py-0.5 text-xs font-medium rounded-full',
                            'bg-green-100 text-green-800' => $item->is_active,
                            'bg-red-100 text-red-800' => !$item->is_active,
                        ])>{{ $item->is_active ? 'Tampil' : 'Sembunyi' }}</span>
                        @endcan
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                        @can('news.edit')
                        <a href="{{ route('news.edit', $item) }}" wire:navigate
                           class="text-indigo-600 hover:text-indigo-900 font-medium mr-3">Edit</a>
                        @endcan
                        @can('news.delete')
                        <button wire:click="delete({{ $item->id }})"
                                wire:confirm="Yakin ingin menghapus berita '{{ $item->title }}'?"
                                class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500">
                        Tidak ada data berita. @can('news.create') <a href="{{ route('news.create') }}" wire:navigate class="text-indigo-600 font-medium">Tambah berita baru</a> @endcan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="md:hidden space-y-3">
        @forelse($news as $item)
        <div class="bg-white rounded-lg shadow-sm p-4">
            <div class="flex items-start justify-between mb-2">
                <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-semibold text-gray-900 truncate">{{ $item->title }}</h3>
                    <p class="text-xs text-gray-500">{{ $item->news_date->format('d-m-Y') }} &middot; {{ $item->sender }}</p>
                </div>
                <span @class([
                    'ml-2 px-2 py-0.5 text-xs font-medium rounded-full flex-shrink-0',
                    'bg-green-100 text-green-800' => $item->is_active,
                    'bg-red-100 text-red-800' => !$item->is_active,
                ])>{{ $item->is_active ? 'Tampil' : 'Sembunyi' }}</span>
            </div>
            <div class="pt-3 border-t border-gray-100 flex gap-3">
                @can('news.edit')
                <a href="{{ route('news.edit', $item) }}" wire:navigate class="text-indigo-600 text-sm font-medium">Edit</a>
                @endcan
                @can('news.delete')
                <button wire:click="delete({{ $item->id }})"
                        wire:confirm="Yakin ingin menghapus berita ini?"
                        class="text-red-600 text-sm font-medium">Hapus</button>
                @endcan
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow-sm p-6 text-center text-sm text-gray-500">
            Tidak ada data berita.
        </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $news->links() }}
    </div>
</div>
