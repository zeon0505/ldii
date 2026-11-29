@extends('layouts.app')

@section('title', 'Berita - DPD LDII Kabupaten Wonogiri')

@section('content')

<div class="gradient-teal text-white py-10 border-b border-teal-700">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 text-teal-200 text-xs mb-2">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
            <span>/</span>
            <span class="text-white">Berita</span>
        </div>
        <h1 class="text-3xl font-bold">Berita Terkini</h1>
        <p class="text-teal-100/80 mt-1 text-sm">Informasi dan kabar terbaru dari DPD LDII Kabupaten Wonogiri</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-12">
    @if($beritas->isNotEmpty())
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($beritas as $berita)
        <a href="{{ route('berita.show', $berita->slug) }}" class="card-news flex flex-col group">
            <div class="relative overflow-hidden aspect-video bg-teal-50">
                @if($berita->thumbnail)
                    <img src="{{ asset('storage/' . $berita->thumbnail) }}"
                         alt="{{ $berita->judul }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-teal-800 flex items-center justify-center text-teal-200">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                @endif
                <div class="absolute top-3 left-3">
                    <span class="badge">{{ ucfirst($berita->kategori) }}</span>
                </div>
            </div>
            <div class="p-5 flex-1 flex flex-col">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-gray-400 mb-2">
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $berita->formattedTimestamp() }}
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        {{ number_format($berita->views ?? 0) }}x dibaca
                    </span>
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2 line-clamp-2 group-hover:text-teal-700 transition-colors">
                    {{ $berita->judul }}
                </h3>
                @if($berita->ringkasan)
                <p class="text-gray-500 text-sm line-clamp-3 flex-1">{{ $berita->ringkasan }}</p>
                @endif
                <div class="mt-4 inline-flex items-center text-teal-700 font-semibold text-xs">
                    <span>Baca selengkapnya</span>
                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <div class="mt-10">
        {{ $beritas->links() }}
    </div>
    @else
    <div class="text-center py-20 border border-dashed border-gray-200 rounded-xl text-gray-400">
        <p class="text-base font-medium text-gray-500">Belum ada berita yang dipublikasikan.</p>
    </div>
    @endif
</div>
@endsection


