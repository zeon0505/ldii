@extends('layouts.app')

@section('title', 'Pengumuman - DPD LDII Kabupaten Wonogiri')

@section('content')

<div class="gradient-teal text-white py-10 border-b border-teal-700">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 text-teal-200 text-xs mb-2">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
            <span>/</span>
            <span class="text-white">Pengumuman</span>
        </div>
        <h1 class="text-3xl font-bold">Pengumuman</h1>
        <p class="text-teal-100/80 mt-1 text-sm">Pengumuman resmi dari DPD LDII Kabupaten Wonogiri</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12">
    @if($pengumumans->isNotEmpty())
    <div class="space-y-4">
        @foreach($pengumumans as $pengumuman)
        <div class="card p-6">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-teal-50 text-teal-700 rounded-lg flex items-center justify-center flex-shrink-0 border border-teal-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-gray-900 text-base mb-1">
                        {{ $pengumuman->judul }}
                    </h3>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-gray-400 mb-2">
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $pengumuman->formattedTimestamp() }}
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            {{ number_format($pengumuman->views ?? 0) }}x dibaca
                        </span>
                    </div>
                    <p class="text-gray-600 text-sm line-clamp-2">{{ strip_tags($pengumuman->isi) }}</p>
                    <a href="{{ route('pengumuman.show', $pengumuman) }}"
                       class="inline-flex items-center gap-1 text-teal-700 text-xs font-semibold mt-3 hover:text-teal-900">
                        <span>Baca selengkapnya</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-8">{{ $pengumumans->links() }}</div>
    @else
    <div class="text-center py-20 border border-dashed border-gray-200 rounded-xl text-gray-400">
        <p class="text-base font-medium text-gray-500">Belum ada pengumuman.</p>
    </div>
    @endif
</div>
@endsection


