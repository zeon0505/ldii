@extends('layouts.app')

@section('title', $berita->judul . ' - DPD LDII Kabupaten Wonogiri')
@section('description', $berita->ringkasan ?? strip_tags(substr($berita->konten, 0, 160)))

@section('content')

<div class="gradient-teal text-white py-10 border-b border-teal-700">
    <div class="max-w-4xl mx-auto px-4">
        <div class="flex items-center gap-2 text-teal-200 text-xs mb-3">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
            <span>/</span>
            <a href="{{ route('berita.index') }}" class="hover:text-white">Berita</a>
            <span>/</span>
            <span class="text-white truncate max-w-xs">{{ $berita->judul }}</span>
        </div>
        <span class="badge">{{ ucfirst($berita->kategori) }}</span>
        <h1 class="text-2xl md:text-3xl font-bold leading-snug mt-3">{{ $berita->judul }}</h1>
        <p class="text-teal-200 mt-2 text-xs">
            {{ $berita->published_at?->translatedFormat('d F Y') ?? $berita->created_at->translatedFormat('d F Y') }}
        </p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <article class="lg:col-span-2">
            @if($berita->thumbnail)
            <div class="rounded-xl overflow-hidden mb-6 border border-gray-100 shadow-sm">
                <img src="{{ asset('storage/' . $berita->thumbnail) }}"
                     alt="{{ $berita->judul }}"
                     class="w-full object-cover max-h-96">
            </div>
            @endif

            <div class="card p-6 md:p-8">
                @if($berita->ringkasan)
                <div class="bg-teal-50 border-l-4 border-teal-600 p-4 rounded-r-lg mb-6">
                    <p class="text-teal-900 text-sm font-medium">{{ $berita->ringkasan }}</p>
                </div>
                @endif

                <div class="prose prose-teal max-w-none text-gray-700 leading-relaxed text-sm md:text-base">
                    {!! nl2br(e($berita->konten)) !!}
                </div>
            </div>

            <div class="mt-6 card p-5 flex items-center gap-3">
                <span class="text-gray-600 text-sm font-medium">Bagikan:</span>
                <a href="https://wa.me/?text={{ urlencode($berita->judul . ' - ' . request()->url()) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-colors">
                    WhatsApp
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-colors">
                    Facebook
                </a>
            </div>
        </article>

        <aside>
            <div class="card p-5 sticky top-20">
                <h3 class="font-bold text-gray-900 text-base mb-4 border-b border-gray-100 pb-2">Berita Terkait</h3>
                @forelse($beritaTerkait as $b)
                <a href="{{ route('berita.show', $b->slug) }}"
                   class="flex gap-3 group mb-4 pb-4 border-b border-gray-100 last:border-0 last:mb-0 last:pb-0">
                    <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 bg-teal-50">
                        @if($b->thumbnail)
                            <img src="{{ asset('storage/' . $b->thumbnail) }}" alt="{{ $b->judul }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-teal-800 flex items-center justify-center text-teal-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-1">{{ $b->published_at?->translatedFormat('d M Y') }}</p>
                        <h4 class="text-xs font-semibold text-gray-800 group-hover:text-teal-700 transition-colors line-clamp-2">{{ $b->judul }}</h4>
                    </div>
                </a>
                @empty
                <p class="text-gray-400 text-xs">Belum ada berita terkait.</p>
                @endforelse
            </div>
        </aside>
    </div>
</div>
@endsection


