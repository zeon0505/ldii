@extends('layouts.app')

@section('title', '8 Pokok Pikiran LDII - DPD LDII Kabupaten Wonogiri')

@section('content')

<div class="gradient-teal text-white py-10 border-b border-teal-700">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 text-teal-200 text-xs mb-2">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a> <span>/</span>
            <span>Organisasi</span> <span>/</span>
            <span class="text-white">8 Pokok Pikiran LDII</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold">8 Pokok Pikiran LDII</h1>
        <p class="text-teal-100/90 text-sm mt-1">Pokok-Pokok Pikiran LDII untuk Program Pembangunan Berkelanjutan Jangka Panjang</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-8 sm:py-12">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        {{-- Document Frame Toolbar --}}
        <div class="bg-gray-800 text-white px-4 sm:px-5 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <svg class="w-5 h-5 text-teal-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span class="text-xs sm:text-sm font-medium truncate">8 Pokok Pikiran LDII (4 Halaman)</span>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ asset('assets/8-pokok-pikiran-ldii.webp') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 bg-gray-700 hover:bg-gray-600 text-gray-100 text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span>Buka Penuh</span>
                </a>
            </div>
        </div>

        {{-- Scrollable Document Frame --}}
        <div class="bg-gray-200 p-3 sm:p-6 overflow-y-auto h-[72vh] min-h-[460px] max-h-[820px]">
            <div class="max-w-2xl mx-auto bg-white shadow-md rounded overflow-hidden">
                <img src="{{ asset('assets/8-pokok-pikiran-ldii.webp') }}"
                     alt="8 Pokok Pikiran LDII untuk Program Pembangunan Berkelanjutan Jangka Panjang"
                     class="w-full h-auto block select-none">
            </div>
        </div>
    </div>
</div>
@endsection
