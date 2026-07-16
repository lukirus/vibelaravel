<div>
    <div class="sm:flex sm:items-center sm:justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Produk</h2>
        <div class="flex items-center gap-3 mt-3 sm:mt-0">
            @can('products.export')
            <button wire:click="exportExcel"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export Excel
            </button>
            @endcan
            @can('products.create')
            <a href="{{ route('products.create') }}" wire:navigate
               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Produk
            </a>
            @endcan
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari nama, SKU, atau kategori..."
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <select wire:model.live="categoryFilter" class="rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua Kategori</option>
                @foreach($this->categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" wire:click="sortBy('sku')">
                        <span class="flex items-center gap-1">
                            SKU
                            @if($sortField === 'sku')
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                </svg>
                            @endif
                        </span>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" wire:click="sortBy('name')">
                        <span class="flex items-center gap-1">
                            Nama
                            @if($sortField === 'name')
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                </svg>
                            @endif
                        </span>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" wire:click="sortBy('price')">
                        <span class="flex items-center gap-1 justify-end">
                            Harga
                            @if($sortField === 'price')
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                </svg>
                            @endif
                        </span>
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" wire:click="sortBy('stock')">
                        <span class="flex items-center gap-1 justify-center">
                            Stok
                            @if($sortField === 'stock')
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
                @forelse($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-500">{{ $product->sku }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $product->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <span class="px-2 py-0.5 bg-gray-100 text-gray-700 rounded-full text-xs">{{ $product->category ?: '-' }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                        <span @class([
                            'px-2 py-0.5 text-xs font-medium rounded-full',
                            'bg-red-100 text-red-800' => $product->stock == 0,
                            'bg-yellow-100 text-yellow-800' => $product->stock > 0 && $product->stock <= 10,
                            'bg-green-100 text-green-800' => $product->stock > 10,
                        ])>{{ $product->stock }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span @class([
                            'px-2 py-0.5 text-xs font-medium rounded-full',
                            'bg-green-100 text-green-800' => $product->is_active,
                            'bg-red-100 text-red-800' => !$product->is_active,
                        ])>{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                        @can('products.edit')
                        <a href="{{ route('products.edit', $product) }}" wire:navigate
                           class="text-indigo-600 hover:text-indigo-900 font-medium mr-3">Edit</a>
                        @endcan
                        @can('products.delete')
                        <button wire:click="delete({{ $product->id }})"
                                wire:confirm="Yakin ingin menghapus produk '{{ $product->name }}'?"
                                class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">
                        Tidak ada data produk. @can('products.create') <a href="{{ route('products.create') }}" wire:navigate class="text-indigo-600 font-medium">Tambah produk baru</a> @endcan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="md:hidden space-y-3">
        @forelse($products as $product)
        <div class="bg-white rounded-lg shadow-sm p-4">
            <div class="flex items-start justify-between mb-2">
                <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-semibold text-gray-900 truncate">{{ $product->name }}</h3>
                    <p class="text-xs text-gray-500 font-mono">{{ $product->sku }}</p>
                </div>
                <span @class([
                    'ml-2 px-2 py-0.5 text-xs font-medium rounded-full flex-shrink-0',
                    'bg-green-100 text-green-800' => $product->is_active,
                    'bg-red-100 text-red-800' => !$product->is_active,
                ])>{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            </div>
            <div class="grid grid-cols-2 gap-2 text-xs mb-3">
                <div>
                    <span class="text-gray-500">Kategori:</span>
                    <span class="text-gray-800 ml-1">{{ $product->category ?: '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Stok:</span>
                    <span class="font-medium ml-1">{{ $product->stock }}</span>
                </div>
                <div class="col-span-2">
                    <span class="text-gray-500">Harga:</span>
                    <span class="text-gray-900 font-semibold ml-1">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="pt-3 border-t border-gray-100 flex gap-3">
                @can('products.edit')
                <a href="{{ route('products.edit', $product) }}" wire:navigate class="text-indigo-600 text-sm font-medium">Edit</a>
                @endcan
                @can('products.delete')
                <button wire:click="delete({{ $product->id }})"
                        wire:confirm="Yakin ingin menghapus produk ini?"
                        class="text-red-600 text-sm font-medium">Hapus</button>
                @endcan
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow-sm p-6 text-center text-sm text-gray-500">
            Tidak ada data produk.
        </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>
