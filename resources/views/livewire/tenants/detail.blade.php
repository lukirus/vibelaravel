<div>
    <!-- Back link -->
    <a href="{{ route('tenants.index') }}" wire:navigate
       class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke daftar tenant
    </a>

    <!-- Tenant Info Header -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $tenant->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">Slug: {{ $tenant->slug }}</p>
                <p class="text-xs text-gray-400 mt-1">Dibuat: {{ $tenant->created_at->format('d M Y, H:i') }}</p>
            </div>
            <span @class([
                'px-3 py-1 text-sm font-medium rounded-full',
                'bg-green-100 text-green-800' => $tenant->is_active,
                'bg-red-100 text-red-800' => !$tenant->is_active,
            ])>
                {{ $tenant->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>
        <div class="mt-4 flex gap-3">
            <a href="{{ route('tenants.edit', $tenant) }}" wire:navigate
               class="inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Tenant
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">Total User</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $counts['users'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">User Aktif</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ $counts['active_users'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Produk</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $counts['products'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5">
            <p class="text-sm text-gray-500">Produk Aktif</p>
            <p class="text-2xl font-bold text-indigo-600 mt-1">{{ $counts['active_products'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Users by Role -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Jumlah User per Role</h3>
            @if(empty($usersByRole))
                <p class="text-sm text-gray-500">Belum ada user di tenant ini.</p>
            @else
                <div class="space-y-2">
                    @foreach($usersByRole as $role => $count)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-700">{{ ucfirst($role) }}</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                            {{ $count }}
                        </span>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">5 User Terbaru</h3>
            @if($recentUsers->isEmpty())
                <p class="text-sm text-gray-500">Belum ada user di tenant ini.</p>
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach($recentUsers as $user)
                    <li class="py-2 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $user->email }}</p>
                        </div>
                        <span class="text-xs text-gray-400">
                            @if($user->roles->isNotEmpty())
                                {{ $user->roles->pluck('name')->join(', ') }}
                            @else
                                <span class="text-gray-300">-</span>
                            @endif
                        </span>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
