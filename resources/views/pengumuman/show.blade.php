@extends('layouts.app')

@section('title', $pengumuman->judul . ' - DPD LDII Kabupaten Wonogiri')

@section('content')

<div class="gradient-teal text-white py-10 border-b border-teal-700">
    <div class="max-w-4xl mx-auto px-4">
        <div class="flex items-center gap-2 text-teal-200 text-xs mb-3">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
            <span>/</span>
            <a href="{{ route('pengumuman.index') }}" class="hover:text-white">Pengumuman</a>
            <span>/</span>
            <span class="text-white">Detail</span>
        </div>
        <h1 class="text-2xl md:text-3xl font-bold leading-snug">{{ $pengumuman->judul }}</h1>
        <p class="text-teal-200 mt-2 text-xs">
            {{ $pengumuman->published_at?->translatedFormat('d F Y') ?? $pengumuman->created_at->translatedFormat('d F Y') }}
        </p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="card p-6 md:p-8">
        <div class="prose prose-teal max-w-none text-gray-700 leading-relaxed text-sm md:text-base">
            {!! nl2br(e($pengumuman->isi)) !!}
        </div>

        @if($pengumuman->lampiran)
        <div class="mt-8 pt-6 border-t border-gray-100">
            <a href="{{ asset('storage/' . $pengumuman->lampiran) }}"
               target="_blank"
               class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Unduh Lampiran</span>
            </a>
        </div>
        @endif
    </div>

    <div class="mt-6">
        <a href="{{ route('pengumuman.index') }}" class="btn-secondary">
            Kembali ke Pengumuman
        </a>
    </div>
</div>
@endsection
