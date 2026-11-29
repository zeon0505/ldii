@extends('layouts.app')

@section('title', 'Kontak - DPD LDII Kabupaten Wonogiri')

@section('content')

<div class="gradient-teal text-white py-10 border-b border-teal-700">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 text-teal-200 text-xs mb-2">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a> <span>/</span>
            <span>Organisasi</span> <span>/</span>
            <span class="text-white">Kontak</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold">Kontak</h1>
        <p class="text-teal-100/90 text-sm mt-1">Informasi Alamat dan Kanal Resmi DPD LDII Kabupaten Wonogiri</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-10 sm:py-14">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Alamat --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <h2 class="text-lg font-bold text-gray-900 mb-2">Alamat Sekretariat</h2>
            <p class="text-gray-600 text-sm leading-relaxed">
                Dewan Pimpinan Daerah Lembaga Dakwah Islam Indonesia (DPD LDII) Kabupaten Wonogiri<br>
                Bulusari, RT 2 RW 4 Bulusulur, Wonogiri, Jawa Tengah
            </p>
        </div>

        {{-- Email --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h2 class="text-lg font-bold text-gray-900 mb-2">Email Resmi</h2>
            <p class="text-gray-500 text-sm mb-3">
                Untuk keperluan korespondensi, informasi kegiatan, dan kerja sama:
            </p>
            <a href="mailto:dpdldiiwng2023@gmail.com"
               class="inline-flex items-center gap-2 text-teal-700 hover:text-teal-900 font-semibold text-sm break-all">
                <span>dpdldiiwng2023@gmail.com</span>
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- Kanal Resmi --}}
    <div class="mt-6 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-1.5">Media Sosial Resmi</h2>
        <p class="text-gray-500 text-sm mb-4">Ikuti informasi dan dokumentasi kegiatan DPD LDII Kabupaten Wonogiri melalui kanal resmi kami:</p>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="https://www.instagram.com/ldii_wonogiri?utm_source=ig_web_button_share_sheet&bqrl=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer"
               class="btn-primary justify-center">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                </svg>
                <span>Instagram (@ldii_wonogiri)</span>
            </a>
            <a href="https://youtube.com/@ldiitvwonogiri?si=-vlyujJUUUftfeXZ" target="_blank" rel="noopener noreferrer"
               class="btn-secondary justify-center">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M23.495 6.205a3.007 3.007 0 00-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 00.527 6.205a31.247 31.247 0 00-.522 5.805 31.247 31.247 0 00.522 5.783 3.007 3.007 0 002.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 002.088-2.088 31.247 31.247 0 00.5-5.783 31.247 31.247 0 00-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/>
                </svg>
                <span>YouTube (LDII TV Wonogiri)</span>
            </a>
        </div>
    </div>
</div>
@endsection
