<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'VibeLaravel') }} — Platform Manajemen Bisnis</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-white">

    <!-- Navbar -->
    <nav class="fixed top-0 inset-x-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo --}}
                <a href="/" class="flex items-center gap-2.5 font-extrabold text-xl text-gray-900 tracking-tight">
                    <span class="flex items-center justify-center w-9 h-9 bg-indigo-600 text-white rounded-lg text-sm font-bold">V</span>
                    {{ config('app.name', 'VibeLaravel') }}
                </a>

                {{-- Nav links (desktop) --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="#features" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors">Fitur</a>
                    <a href="#about" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors">Tentang</a>
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition shadow-sm">
                            Masuk
                        </a>
                    @endif
                </div>

                {{-- Mobile login --}}
                <div class="md:hidden">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-3 py-1.5 text-sm font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition">
                            Masuk
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="relative pt-28 pb-20 sm:pt-36 sm:pb-28 overflow-hidden">
        {{-- Background gradient --}}
        <div class="absolute inset-0 -z-10">
            <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-[800px] h-[800px] rounded-full bg-gradient-to-br from-indigo-50 via-indigo-100/50 to-transparent blur-3xl"></div>
            <div class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/3 w-[600px] h-[600px] rounded-full bg-gradient-to-tr from-blue-50 via-blue-100/40 to-transparent blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-50 border border-indigo-100 rounded-full text-xs font-semibold text-indigo-700 mb-6">
                    <span class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse"></span>
                    Multi-Tenant Ready
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    Satu Platform,
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-blue-600">Banyak Organisasi</span>
                </h1>

                <p class="mt-6 text-lg sm:text-xl text-gray-500 leading-relaxed max-w-2xl mx-auto">
                    Kelola banyak perusahaan dalam satu aplikasi. Role-based access control, data terisolasi per tenant, dan siap pakai dalam hitungan menit.
                </p>

                <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 text-base font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition shadow-lg shadow-indigo-600/25 hover:shadow-indigo-600/40">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Masuk ke Aplikasi
                        </a>
                    @endif
                    <a href="#features"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 text-base font-semibold text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-200 transition">
                        Jelajahi Fitur
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>
                </div>

                {{-- Stats --}}
                <div class="mt-16 grid grid-cols-2 sm:grid-cols-4 gap-6">
                    <div class="text-center">
                        <p class="text-3xl font-extrabold text-gray-900">4</p>
                        <p class="text-sm text-gray-500 mt-1">Role Bawaan</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-extrabold text-gray-900">∞</p>
                        <p class="text-sm text-gray-500 mt-1">Tenant</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-extrabold text-gray-900">1</p>
                        <p class="text-sm text-gray-500 mt-1">File SQLite</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-extrabold text-gray-900">&lt;5</p>
                        <p class="text-sm text-gray-500 mt-1">Menit Instalasi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="py-20 sm:py-28 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                    Dibangun untuk Skala Bisnis
                </h2>
                <p class="mt-4 text-lg text-gray-500">
                    Semua yang Anda butuhkan untuk mengelola aplikasi multi-organisasi dalam satu tempat.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- Feature 1 --}}
                <div class="group bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:border-indigo-100 transition">
                    <div class="w-12 h-12 flex items-center justify-center bg-indigo-50 text-indigo-600 rounded-xl mb-4 group-hover:bg-indigo-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Multi-Tenant</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Satu instalasi, banyak organisasi. Data terisolasi penuh per tenant dengan proteksi tiga lapis: Global Scope, Middleware, dan Policy.
                    </p>
                </div>

                {{-- Feature 2 --}}
                <div class="group bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:border-indigo-100 transition">
                    <div class="w-12 h-12 flex items-center justify-center bg-blue-50 text-blue-600 rounded-xl mb-4 group-hover:bg-blue-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Role & Permission</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Kontrol akses granular dengan format <code class="bg-gray-100 px-1.5 py-0.5 rounded text-xs font-mono">module.action</code>. 4 role bawaan siap pakai: Super Admin, Tenant Admin, Manager, Staff.
                    </p>
                </div>

                {{-- Feature 3 --}}
                <div class="group bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:border-indigo-100 transition">
                    <div class="w-12 h-12 flex items-center justify-center bg-emerald-50 text-emerald-600 rounded-xl mb-4 group-hover:bg-emerald-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h16M4 18h16M9 6v12"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Menu Dinamis</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Sidebar menu otomatis menyesuaikan hak akses user. Dikelola dari database — tambah, ubah, atau sembunyikan menu tanpa deploy ulang.
                    </p>
                </div>

                {{-- Feature 4 --}}
                <div class="group bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:border-indigo-100 transition">
                    <div class="w-12 h-12 flex items-center justify-center bg-orange-50 text-orange-600 rounded-xl mb-4 group-hover:bg-orange-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Export Excel</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Ekspor data ke Excel (.xlsx) sesuai filter yang sedang aktif. Bukan semua data — hanya yang Anda lihat di layar.
                    </p>
                </div>

                {{-- Feature 5 --}}
                <div class="group bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:border-indigo-100 transition">
                    <div class="w-12 h-12 flex items-center justify-center bg-purple-50 text-purple-600 rounded-xl mb-4 group-hover:bg-purple-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Audit Trail Lengkap</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Setiap login, CRUD, export, dan perubahan role tercatat dengan user, IP, dan timestamp. Siap audit kapan saja.
                    </p>
                </div>

                {{-- Feature 6 --}}
                <div class="group bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:border-indigo-100 transition">
                    <div class="w-12 h-12 flex items-center justify-center bg-rose-50 text-rose-600 rounded-xl mb-4 group-hover:bg-rose-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Responsif Mobile</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Tabel otomatis jadi card, sidebar jadi drawer. Nyaman dipakai di desktop, tablet, maupun smartphone.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Tech stack bar --}}
    <section class="py-12 bg-white border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-xs font-semibold text-gray-400 uppercase tracking-widest mb-6">Dibangun dengan</p>
            <div class="flex flex-wrap items-center justify-center gap-x-10 gap-y-4">
                <span class="text-sm font-semibold text-gray-500 hover:text-gray-900 transition">Laravel</span>
                <span class="text-sm font-semibold text-gray-500 hover:text-gray-900 transition">Livewire 3</span>
                <span class="text-sm font-semibold text-gray-500 hover:text-gray-900 transition">Alpine.js</span>
                <span class="text-sm font-semibold text-gray-500 hover:text-gray-900 transition">Tailwind CSS</span>
                <span class="text-sm font-semibold text-gray-500 hover:text-gray-900 transition">SQLite</span>
                <span class="text-sm font-semibold text-gray-500 hover:text-gray-900 transition">spatie/laravel-permission</span>
                <span class="text-sm font-semibold text-gray-500 hover:text-gray-900 transition">maatwebsite/excel</span>
            </div>
        </div>
    </section>

    {{-- About / CTA --}}
    <section id="about" class="py-20 sm:py-28">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                Siap Pakai dalam Hitungan Menit
            </h2>
            <p class="mt-4 text-lg text-gray-500 max-w-2xl mx-auto">
                Clone, install dependency, migrate, seed — dan aplikasi sudah berjalan dengan 4 akun default, data demo, dan semua modul aktif.
            </p>

            <div class="mt-10 bg-gray-900 rounded-2xl p-6 sm:p-8 text-left font-mono text-sm text-gray-300 overflow-x-auto shadow-xl">
                <div class="flex items-center gap-2 mb-4">
                    <span class="w-3 h-3 rounded-full bg-red-400"></span>
                    <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
                    <span class="w-3 h-3 rounded-full bg-green-400"></span>
                </div>
                <p><span class="text-gray-500">$</span> git clone &lt;repo-url&gt; vibelaravel</p>
                <p><span class="text-gray-500">$</span> cd vibelaravel</p>
                <p><span class="text-gray-500">$</span> composer install && npm install && npm run build</p>
                <p><span class="text-gray-500">$</span> touch database/database.sqlite</p>
                <p><span class="text-gray-500">$</span> php artisan migrate --seed</p>
                <p class="mt-2 text-emerald-400"># Selesai. Jalankan `php artisan serve` dan buka browser.</p>
            </div>

            <div class="mt-10">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 px-8 py-3.5 text-base font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition shadow-lg shadow-indigo-600/25">
                        Mulai Sekarang
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-10 border-t border-gray-100 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-sm text-gray-500">
                    <span class="flex items-center justify-center w-6 h-6 bg-indigo-600 text-white rounded text-xs font-bold">V</span>
                    {{ config('app.name', 'VibeLaravel') }}
                </div>
                <p class="text-xs text-gray-400">
                    Laravel v{{ Illuminate\Foundation\Application::VERSION }} &middot; PHP {{ PHP_VERSION }} &middot; Open Source MIT
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
