<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'VibeLaravel') }} — Masuk</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-gray-50">

    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-5xl bg-white rounded-2xl shadow-xl flex overflow-hidden">

            {{-- Left — illustration --}}
            <div class="hidden lg:flex lg:w-1/2 bg-gray-900 relative overflow-hidden items-center justify-center">
                {{-- Gradient orbs --}}
                <div class="absolute -top-20 -right-20 w-64 h-64 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full opacity-40 blur-3xl"></div>
                <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-gradient-to-tr from-blue-500 to-cyan-400 rounded-full opacity-30 blur-3xl"></div>
                <div class="absolute top-1/4 right-1/4 w-32 h-32 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-full opacity-25 blur-2xl"></div>

                {{-- Grid pattern --}}
                <div class="absolute inset-0 opacity-[0.04]"
                     style="background-image: url(\"data:image/svg+xml,%3Csvg width='40' height='40' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3Cpattern id='g' width='40' height='40' patternUnits='userSpaceOnUse'%3E%3Cpath d='M 40 0 L 0 0 0 40' fill='none' stroke='white' stroke-width='0.5'/%3E%3C/pattern%3E%3C/defs%3E%3Crect width='100%25' height='100%25' fill='url(%23g)'/%3E%3C/svg%3E\");">
                </div>

                {{-- SVG illustration --}}
                <div class="relative z-10 w-4/5 max-w-sm">
                    <svg viewBox="0 0 400 320" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
                        {{-- Window --}}
                        <rect x="20" y="20" width="360" height="250" rx="12" fill="white" opacity="0.08"/>
                        <rect x="20" y="20" width="360" height="36" rx="12" fill="white" opacity="0.06"/>
                        <rect x="20" y="44" width="360" height="12" fill="white" opacity="0.08"/>
                        <circle cx="38" cy="38" r="5" fill="#EF4444" opacity="0.7"/>
                        <circle cx="54" cy="38" r="5" fill="#F59E0B" opacity="0.7"/>
                        <circle cx="70" cy="38" r="5" fill="#10B981" opacity="0.7"/>
                        {{-- Sidebar --}}
                        <rect x="20" y="56" width="100" height="214" fill="white" opacity="0.05"/>
                        <rect x="38" y="76" width="65" height="6" rx="3" fill="white" opacity="0.15"/>
                        <rect x="38" y="92" width="55" height="5" rx="2.5" fill="white" opacity="0.1"/>
                        <rect x="38" y="107" width="60" height="5" rx="2.5" fill="white" opacity="0.1"/>
                        <rect x="38" y="122" width="45" height="5" rx="2.5" fill="white" opacity="0.1"/>
                        {{-- Cards --}}
                        <rect x="140" y="72" width="70" height="50" rx="8" fill="white" opacity="0.1"/>
                        <rect x="220" y="72" width="70" height="50" rx="8" fill="white" opacity="0.1"/>
                        <rect x="300" y="72" width="65" height="50" rx="8" fill="white" opacity="0.1"/>
                        {{-- Table area --}}
                        <rect x="140" y="136" width="225" height="130" rx="8" fill="white" opacity="0.06"/>
                        <line x1="155" y1="158" x2="350" y2="158" stroke="white" stroke-opacity="0.06"/>
                        <line x1="155" y1="180" x2="350" y2="180" stroke="white" stroke-opacity="0.04"/>
                        <line x1="155" y1="202" x2="350" y2="202" stroke="white" stroke-opacity="0.04"/>
                        <line x1="155" y1="224" x2="350" y2="224" stroke="white" stroke-opacity="0.04"/>
                        {{-- User avatar --}}
                        <circle cx="340" cy="280" r="14" fill="white" opacity="0.12"/>
                        <rect x="300" y="280" width="100" height="6" rx="3" fill="white" opacity="0.08"/>
                    </svg>

                    {{-- Text overlay --}}
                    <div class="text-center mt-6">
                        <p class="text-white/70 text-sm font-medium">Kelola banyak organisasi</p>
                        <p class="text-white/40 text-xs mt-1">dalam satu platform</p>
                    </div>
                </div>

                {{-- Logo top-left --}}
                <a href="/" class="absolute top-6 left-6 flex items-center gap-2.5 z-20">
                    <span class="flex items-center justify-center w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-lg text-sm font-extrabold">V</span>
                    <span class="text-lg font-extrabold text-white tracking-tight">{{ config('app.name', 'VibeLaravel') }}</span>
                </a>
            </div>

            {{-- Right — form --}}
            <div class="flex-1 flex flex-col justify-center px-6 sm:px-12 py-10">
                {{-- Mobile logo --}}
                <div class="lg:hidden mb-6 text-center">
                    <a href="/" class="inline-flex items-center gap-2.5">
                        <span class="flex items-center justify-center w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-lg text-sm font-bold">V</span>
                        <span class="text-lg font-extrabold text-gray-900 tracking-tight">{{ config('app.name', 'VibeLaravel') }}</span>
                    </a>
                </div>

                <div class="w-full max-w-sm mx-auto">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

</body>
</html>
