<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — DPD LDII Wonogiri</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo-ldii.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logo-ldii.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen">

<div class="flex min-h-screen">
    {{-- ═══════════════════ SIDEBAR ═══════════════════ --}}
    <aside id="sidebar" class="w-64 gradient-teal flex-shrink-0 flex flex-col fixed inset-y-0 left-0 z-30 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
        {{-- Logo --}}
        <div class="p-6 border-b border-teal-600">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 flex items-center justify-center flex-shrink-0">
                    <img src="{{ asset('assets/logo-ldii.png') }}" alt="Logo LDII" class="w-full h-full object-contain">
                </div>
                <div>
                    <p class="text-white font-bold text-sm leading-tight">Admin Panel</p>
                    <p class="text-teal-300 text-xs">DPD LDII Wonogiri</p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}"
               class="admin-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2v0"/>
                </svg>
                Dashboard
            </a>

            <div class="pt-4 pb-1">
                <p class="text-teal-400 text-xs font-semibold uppercase tracking-widest px-4">Konten</p>
            </div>

            <a href="{{ route('admin.berita.index') }}"
               class="admin-sidebar-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
                Berita
            </a>

            <a href="{{ route('admin.kategori.index') }}"
               class="admin-sidebar-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                Kategori
            </a>

            <a href="{{ route('admin.pengumuman.index') }}"
               class="admin-sidebar-link {{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
                Pengumuman
            </a>

            <div class="pt-4">
                <a href="{{ route('home') }}" target="_blank"
                   class="admin-sidebar-link">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Lihat Website
                </a>
            </div>
        </nav>

        {{-- User Info --}}
        <div class="p-4 border-t border-teal-600">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 bg-teal-500 rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-sm">{{ substr(auth()->user()->name ?? 'A', 0, 1) }}</span>
                </div>
                <div>
                    <p class="text-white font-semibold text-sm">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-teal-300 text-xs">{{ auth()->user()->email ?? '' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left admin-sidebar-link text-sm py-2 hover:bg-red-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Overlay for mobile --}}
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden hidden" onclick="toggleSidebar()"></div>

    {{-- ═══════════════════ MAIN CONTENT ═══════════════════ --}}
    <div class="flex-1 min-w-0 lg:ml-64 flex flex-col min-h-screen">
        {{-- Top Bar --}}
        <header class="bg-white shadow-sm sticky top-0 z-10">
            <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3 sm:py-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button onclick="toggleSidebar()" class="lg:hidden text-gray-500 hover:text-teal-700 p-1 -ml-1 flex-shrink-0" aria-label="Buka Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-xl font-bold text-gray-800 truncate">@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="text-xs sm:text-sm text-gray-500 hidden sm:block flex-shrink-0">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 p-4 sm:p-6">
            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="mb-5 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3 text-sm" id="flash-success">
                <svg class="w-5 h-5 flex-shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
                <button onclick="document.getElementById('flash-success').remove()" class="ml-auto text-green-500 hover:text-green-700" aria-label="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-3 text-sm">
                <svg class="w-5 h-5 flex-shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    // Auto hide flash messages
    setTimeout(() => {
        const flash = document.getElementById('flash-success');
        if (flash) flash.style.display = 'none';
    }, 5000);
</script>

@stack('scripts')
</body>
</html>

