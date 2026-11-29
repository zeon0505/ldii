<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DPD LDII Kabupaten Wonogiri')</title>
    <meta name="description" content="@yield('description', 'Website Resmi Dewan Pimpinan Daerah Lembaga Dakwah Islam Indonesia Kabupaten Wonogiri')">

    <link rel="icon" type="image/png" href="{{ asset('assets/logo-ldii.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logo-ldii.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800">

{{-- ═══════════════════════════════ HEADER / NAVBAR ══════════════════════════════ --}}
<header>
    {{-- Top Bar --}}
    <div class="bg-teal-900 text-white py-3.5 px-4 border-b border-teal-800">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-4 group">
                {{-- Logo --}}
                <div class="flex-shrink-0 w-14 h-14 flex items-center justify-center">
                    <img src="{{ asset('assets/logo-ldii.png') }}" alt="Logo LDII" class="w-full h-full object-contain">
                </div>
                {{-- Header Text --}}
                <div>
                    <p class="text-teal-200 text-[11px] font-semibold uppercase tracking-widest">DEWAN PIMPINAN DAERAH</p>
                    <h1 class="text-white font-bold text-base md:text-lg leading-snug tracking-tight">
                        LEMBAGA DAKWAH ISLAM INDONESIA (LDII)
                    </h1>
                    <p class="text-teal-200/90 text-xs mt-0.5 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 flex-shrink-0 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Kabupaten Wonogiri, Bulusari, RT 2 RW 4 Bulusulur, Wonogiri</span>
                    </p>
                </div>
            </a>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="navbar">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-13">
                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'bg-teal-700 text-white' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Beranda</span>
                    </a>

                    {{-- Organisasi Dropdown --}}
                    <div class="relative group">
                        <button type="button" class="nav-link {{ request()->is('organisasi*') ? 'bg-teal-700 text-white' : '' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span>Organisasi</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-150 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="nav-dropdown z-50">
                            <a href="{{ route('organisasi.tentang') }}" class="nav-dropdown-item">
                                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Tentang LDII</span>
                            </a>
                            <a href="{{ route('organisasi.susunan-pengurus') }}" class="nav-dropdown-item">
                                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>Susunan Pengurus</span>
                            </a>
                            <a href="{{ route('organisasi.8-pokok-pikiran') }}" class="nav-dropdown-item">
                                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                                <span>8 Pokok Pikiran LDII</span>
                            </a>
                            <a href="{{ route('organisasi.contact') }}" class="nav-dropdown-item">
                                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <span>Kontak</span>
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('berita.index') }}" class="nav-link {{ request()->is('berita*') ? 'bg-teal-700 text-white' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                        <span>Berita</span>
                    </a>
                    <a href="{{ route('pengumuman.index') }}" class="nav-link {{ request()->is('pengumuman*') ? 'bg-teal-700 text-white' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                        <span>Pengumuman</span>
                    </a>

                    @auth
                    <div class="ml-2 pl-3 border-l border-teal-700/70">
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center gap-1.5 bg-teal-900/70 hover:bg-teal-950 text-teal-100 hover:text-white border border-teal-600/60 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </div>
                    @endauth
                </div>

                {{-- Mobile Hamburger --}}
                <button id="mobile-menu-btn" type="button"
                    class="md:hidden text-white p-2 rounded-lg hover:bg-teal-700 transition-colors"
                    aria-label="Menu" aria-expanded="false">
                    {{-- Hamburger icon --}}
                    <svg id="icon-menu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    {{-- Close (X) icon --}}
                    <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Menu — slide-down with CSS max-height transition --}}
            <div id="mobile-menu"
                 class="md:hidden overflow-hidden transition-all duration-300 ease-in-out"
                 style="max-height: 0;">
                <div class="pb-4 border-t border-teal-700/60 pt-2">

                    {{-- Beranda --}}
                    <a href="{{ route('home') }}" class="mobile-nav-primary block">Beranda</a>

                    {{-- Organisasi accordion --}}
                    <div class="mt-1">
                        <button id="organisasi-toggle" type="button"
                            class="w-full flex items-center justify-between mobile-nav-primary text-left">
                            <span>Organisasi</span>
                            <svg id="organisasi-chevron"
                                class="w-4 h-4 text-teal-300 transition-transform duration-250 flex-shrink-0"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        {{-- Organisasi sub-items — collapsed by default --}}
                        <div id="organisasi-submenu"
                             class="overflow-hidden transition-all duration-250 ease-in-out"
                             style="max-height: 0;">
                            <a href="{{ route('organisasi.tentang') }}" class="mobile-nav-sub block">Tentang LDII</a>
                            <a href="{{ route('organisasi.susunan-pengurus') }}" class="mobile-nav-sub block">Susunan Pengurus</a>
                            <a href="{{ route('organisasi.8-pokok-pikiran') }}" class="mobile-nav-sub block">8 Pokok Pikiran LDII</a>
                            <a href="{{ route('organisasi.contact') }}" class="mobile-nav-sub block">Kontak</a>
                        </div>
                    </div>

                    {{-- Berita & Pengumuman — grid 2 kolom agar muat 1 layar di HP --}}
                    <div class="mt-2 pt-2 border-t border-teal-700/40 grid grid-cols-2 gap-1">
                        <a href="{{ route('berita.index') }}" class="mobile-nav-accent flex items-center gap-1.5">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                            </svg>
                            Berita
                        </a>
                        <a href="{{ route('pengumuman.index') }}" class="mobile-nav-accent flex items-center gap-1.5">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                            </svg>
                            Pengumuman
                        </a>
                    </div>

                    {{-- Dashboard — hanya muncul jika sudah login --}}
                    @auth
                    <div class="mt-2 pt-2 border-t border-teal-700/40">
                        <a href="{{ route('admin.dashboard') }}" class="mobile-nav-primary flex items-center gap-1.5">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                            Dashboard Admin
                        </a>
                    </div>
                    @endauth

                </div>
            </div>
        </div>
    </nav>
</header>

{{-- ═══════════════════════════════ MAIN CONTENT ══════════════════════════════ --}}
<main id="main-content">
    @yield('content')
</main>

{{-- ═══════════════════════════════ FOOTER ══════════════════════════════ --}}
<footer class="bg-teal-950 text-white mt-16 border-t border-teal-800">
    {{-- Ikuti Kanal Resmi --}}
    <div class="bg-teal-900 py-10 border-b border-teal-800">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h3 class="text-xl font-bold text-white mb-1.5">Ikuti Kanal Resmi Kami</h3>
            <p class="text-teal-200/80 mb-6 text-sm">
                Dapatkan informasi dan dokumentasi kegiatan terbaru dari DPD LDII Kabupaten Wonogiri
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-3">
                {{-- Instagram --}}
                <a href="https://www.instagram.com/ldii_wonogiri?utm_source=ig_web_button_share_sheet&bqrl=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-2.5 bg-white/10 hover:bg-white/20 border border-white/15 text-white font-medium px-6 py-3 rounded-lg transition-colors text-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                    </svg>
                    <span>Instagram</span>
                </a>

                {{-- YouTube --}}
                <a href="https://youtube.com/@ldiitvwonogiri?si=-vlyujJUUUftfeXZ" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-2.5 bg-white/10 hover:bg-white/20 border border-white/15 text-white font-medium px-6 py-3 rounded-lg transition-colors text-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.495 6.205a3.007 3.007 0 00-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 00.527 6.205a31.247 31.247 0 00-.522 5.805 31.247 31.247 0 00.522 5.783 3.007 3.007 0 002.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 002.088-2.088 31.247 31.247 0 00.5-5.783 31.247 31.247 0 00-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/>
                    </svg>
                    <span>YouTube</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Footer Main --}}
    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h4 class="font-semibold text-base mb-3 text-teal-200">Tentang DPD LDII</h4>
                <p class="text-teal-100/80 text-sm leading-relaxed">
                    Dewan Pimpinan Daerah Lembaga Dakwah Islam Indonesia Kabupaten Wonogiri.
                    Berdedikasi untuk dakwah Islam yang santun, berbasis Al-Qur'an dan As-Sunnah.
                </p>
            </div>
            <div>
                <h4 class="font-semibold text-base mb-3 text-teal-200">Navigasi</h4>
                <ul class="space-y-2 text-sm text-teal-100/80">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ route('organisasi.tentang') }}" class="hover:text-white transition-colors">Tentang LDII</a></li>
                    <li><a href="{{ route('berita.index') }}" class="hover:text-white transition-colors">Berita</a></li>
                    <li><a href="{{ route('pengumuman.index') }}" class="hover:text-white transition-colors">Pengumuman</a></li>
                    <li><a href="{{ route('organisasi.contact') }}" class="hover:text-white transition-colors">Kontak</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-base mb-3 text-teal-200">Kontak</h4>
                <ul class="space-y-2.5 text-sm text-teal-100/80">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Bulusari, RT 2 RW 4 Bulusulur, Wonogiri, Jawa Tengah</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <a href="mailto:dpdldiiwng2023@gmail.com" class="hover:text-white transition-colors">dpdldiiwng2023@gmail.com</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Copyright --}}
    <div class="border-t border-teal-900 py-4">
        <div class="max-w-7xl mx-auto px-4 text-center text-teal-300/70 text-xs">
            &copy; {{ date('Y') }} DPD LDII Kabupaten Wonogiri. Hak Cipta Dilindungi.
        </div>
    </div>
</footer>

{{-- ═══════════════════════════════ SCRIPTS ══════════════════════════════ --}}
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    // ── Mobile menu: slide down/up animation ──
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu    = document.getElementById('mobile-menu');
    const iconMenu      = document.getElementById('icon-menu');
    const iconClose     = document.getElementById('icon-close');
    const mainContent   = document.getElementById('main-content');

    let menuOpen = false;

    function openMenu() {
        menuOpen = true;
        mobileMenu.style.maxHeight = '600px'; // cukup besar agar tidak clip saat accordion expand
        mobileMenuBtn.setAttribute('aria-expanded', 'true');
        iconMenu?.classList.add('hidden');
        iconClose?.classList.remove('hidden');
    }

    function closeMenu() {
        menuOpen = false;
        mobileMenu.style.maxHeight = '0';
        mobileMenuBtn.setAttribute('aria-expanded', 'false');
        iconMenu?.classList.remove('hidden');
        iconClose?.classList.add('hidden');
    }

    mobileMenuBtn?.addEventListener('click', function () {
        if (menuOpen) { closeMenu(); } else { openMenu(); }
    });

    // ── Organisasi accordion ──
    const orgToggle  = document.getElementById('organisasi-toggle');
    const orgSubmenu = document.getElementById('organisasi-submenu');
    const orgChevron = document.getElementById('organisasi-chevron');
    let orgOpen = false;

    orgToggle?.addEventListener('click', function () {
        orgOpen = !orgOpen;
        if (orgOpen) {
            orgSubmenu.style.maxHeight = orgSubmenu.scrollHeight + 'px';
            orgChevron?.classList.add('rotate-180');
        } else {
            orgSubmenu.style.maxHeight = '0';
            orgChevron?.classList.remove('rotate-180');
        }
        // Recalculate outer menu height so slide expands cleanly
        if (menuOpen) {
            mobileMenu.style.maxHeight = '600px';
        }
    });

    // ── Close menu + scroll to content on nav link click ──
    mobileMenu?.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            closeMenu();
            setTimeout(function () {
                mainContent?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 150);
        });
    });
</script>

@stack('scripts')
</body>
</html>
