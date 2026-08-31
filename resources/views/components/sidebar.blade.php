@props(['menus'])

@php
    $icons = [
        'heroicon-o-home' => 'M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z',
        'heroicon-o-shopping-bag' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
        'heroicon-o-newspaper' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z',
        'heroicon-o-users' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
        'heroicon-o-shield-check' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
        'heroicon-o-building-office-2' => 'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75-4.5h-.008v.008h-.008V3zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
    ];
@endphp

<aside class="flex flex-col w-64 h-screen bg-gray-900 text-white fixed lg:sticky top-0 z-40 transition-transform duration-300"
       x-cloak
       x-show="sidebarOpen"
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="-translate-x-full"
       x-transition:enter-end="translate-x-0"
       x-transition:leave="transition ease-in duration-200"
       x-transition:leave-start="translate-x-0"
       x-transition:leave-end="-translate-x-full"
       @click.away="if(window.innerWidth < 1024) sidebarOpen = false"
>
    <!-- Logo -->
    <div class="flex items-center justify-between h-16 px-4 border-b border-gray-700">
        <a href="{{ route('dashboard') }}" class="text-xl font-bold text-white" wire:navigate>
            {{ config('app.name', 'VibeLaravel') }}
        </a>
        <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-white p-1">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Tenant Info -->
    @if(auth()->user()->tenant)
    <div class="px-4 py-3 border-b border-gray-700 bg-gray-800">
        <p class="text-xs text-gray-400 uppercase tracking-wider">Tenant</p>
        <p class="text-sm font-medium text-gray-200 truncate">{{ auth()->user()->tenant->name }}</p>
    </div>
    @elseif(auth()->user()->hasRole('super-admin'))
    <div class="px-4 py-3 border-b border-gray-700 bg-gray-800">
        <p class="text-xs text-gray-400 uppercase tracking-wider">Mode</p>
        <p class="text-sm font-medium text-yellow-400">Super Admin</p>
    </div>
    @endif

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 px-3">
        <ul class="space-y-1">
            @foreach($menus as $menu)
                <li>
                    @if(empty($menu['children']))
                        <a href="{{ route($menu['route_name']) }}"
                           @class([
                               'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors',
                               'bg-gray-700 text-white' => request()->routeIs($menu['route_name']),
                               'text-gray-300 hover:bg-gray-700 hover:text-white' => !request()->routeIs($menu['route_name']),
                           ])
                           wire:navigate
                        >
                            @if($menu['icon'] && isset($icons[$menu['icon']]))
                                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="{{ $icons[$menu['icon']] }}"/>
                                </svg>
                            @endif
                            <span>{{ $menu['label'] }}</span>
                        </a>
                    @else
                        <div x-data="{ submenuOpen: {{ request()->routeIs(collect($menu['children'])->pluck('route_name')->filter()->toArray()) ? 'true' : 'false' }} }">
                            <button @click="submenuOpen = !submenuOpen"
                                    class="flex items-center justify-between w-full gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white transition-colors"
                            >
                                <span class="flex items-center gap-3">
                                    @if($menu['icon'] && isset($icons[$menu['icon']]))
                                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="{{ $icons[$menu['icon']] }}"/>
                                        </svg>
                                    @endif
                                    <span>{{ $menu['label'] }}</span>
                                </span>
                                <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-90': submenuOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                            <ul x-show="submenuOpen" x-collapse class="ml-4 mt-1 space-y-1">
                                @foreach($menu['children'] as $child)
                                    <li>
                                        <a href="{{ route($child['route_name']) }}"
                                           @class([
                                               'flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors',
                                               'bg-gray-700 text-white' => request()->routeIs($child['route_name']),
                                               'text-gray-400 hover:bg-gray-700 hover:text-white' => !request()->routeIs($child['route_name']),
                                           ])
                                           wire:navigate
                                        >
                                            <span>{{ $child['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
</aside>

<!-- Backdrop for mobile -->
<div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
     class="fixed inset-0 bg-black/50 z-30 lg:hidden"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
></div>
