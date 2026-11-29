@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 mb-6 sm:mb-8">
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm p-4 sm:p-6 border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-gray-500 text-xs sm:text-sm font-medium">Total Berita</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-1">{{ $totalBerita }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $beritaPublished }} dipublikasikan</p>
            </div>
            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm p-4 sm:p-6 border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-gray-500 text-xs sm:text-sm font-medium">Total Pengumuman</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-1">{{ $totalPengumuman }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $pengumumanPublished }} dipublikasikan</p>
            </div>
            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm p-4 sm:p-6 border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-gray-500 text-xs sm:text-sm font-medium">Berita Aktif</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-1">{{ $beritaPublished }}</p>
                <p class="text-xs text-gray-400 mt-1">dari {{ $totalBerita }} total</p>
            </div>
            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm p-4 sm:p-6 border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-gray-500 text-xs sm:text-sm font-medium">Pengumuman Aktif</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-1">{{ $pengumumanPublished }}</p>
                <p class="text-xs text-gray-400 mt-1">dari {{ $totalPengumuman }} total</p>
            </div>
            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="bg-white rounded-xl sm:rounded-2xl shadow-sm p-4 sm:p-6 border border-gray-100 mb-6 sm:mb-8">
    <h3 class="font-bold text-gray-800 text-base sm:text-lg mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
        </svg>
        Aksi Cepat
    </h3>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3">
        <a href="{{ route('admin.berita.create') }}"
           class="btn-primary text-xs sm:text-sm justify-center px-2.5 py-2.5 sm:px-5 sm:py-2.5">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span class="truncate">Tambah Berita</span>
        </a>
        <a href="{{ route('admin.pengumuman.create') }}"
           class="btn-secondary text-xs sm:text-sm justify-center px-2.5 py-2.5 sm:px-5 sm:py-2.5">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span class="truncate">Pengumuman</span>
        </a>
        <a href="{{ route('admin.berita.index') }}"
           class="btn-secondary text-xs sm:text-sm justify-center px-2.5 py-2.5 sm:px-5 sm:py-2.5">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
            </svg>
            <span class="truncate">Kelola Berita</span>
        </a>
        <a href="{{ route('admin.kategori.index') }}"
           class="btn-secondary text-xs sm:text-sm justify-center px-2.5 py-2.5 sm:px-5 sm:py-2.5">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            <span class="truncate">Kelola Kategori</span>
        </a>
    </div>
</div>

{{-- Recent Berita --}}
<div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 sm:p-6 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-bold text-gray-800 text-base sm:text-lg flex items-center gap-2">
            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
            </svg>
            Berita Terbaru
        </h3>
        <a href="{{ route('admin.berita.index') }}" class="text-teal-600 text-xs sm:text-sm font-medium hover:text-teal-800">
            Lihat semua &rarr;
        </a>
    </div>
    {{-- Mobile Cards (tanpa geser horizontal) --}}
    <div class="sm:hidden divide-y divide-gray-100">
        @forelse($beritaTerbaru as $berita)
        <div class="p-4">
            <div class="flex items-start justify-between gap-2 mb-2">
                <p class="font-semibold text-gray-800 text-sm line-clamp-2 leading-snug">{{ $berita->judul }}</p>
                @if($berita->is_published)
                    <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-[11px] font-semibold px-2 py-0.5 rounded-full flex-shrink-0">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Published
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 text-[11px] font-semibold px-2 py-0.5 rounded-full flex-shrink-0">
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Draft
                    </span>
                @endif
            </div>
            <div class="flex items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2 text-gray-500">
                    <span class="badge">{{ ucfirst($berita->kategori) }}</span>
                    <span>{{ $berita->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="flex items-center gap-3 flex-shrink-0">
                    <a href="{{ route('admin.berita.edit', $berita) }}" class="text-teal-600 font-semibold">Edit</a>
                    <form method="POST" action="{{ route('admin.berita.destroy', $berita) }}"
                          onsubmit="return confirm('Hapus berita ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 font-semibold">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="px-4 py-8 text-center text-gray-400 text-sm">Belum ada berita</div>
        @endforelse
    </div>

    {{-- Desktop Table --}}
    <div class="hidden sm:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Judul</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Kategori</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Status</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Tanggal</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($beritaTerbaru as $berita)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 sm:px-6 py-3.5 font-medium text-gray-800 max-w-xs">
                        <span class="line-clamp-1">{{ $berita->judul }}</span>
                    </td>
                    <td class="px-4 sm:px-6 py-3.5">
                        <span class="badge">{{ ucfirst($berita->kategori) }}</span>
                    </td>
                    <td class="px-4 sm:px-6 py-3.5">
                        @if($berita->is_published)
                            <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Published
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Draft
                            </span>
                        @endif
                    </td>
                    <td class="px-4 sm:px-6 py-3.5 text-gray-500 text-xs">{{ $berita->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 sm:px-6 py-3.5">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.berita.edit', $berita) }}"
                               class="text-teal-600 hover:text-teal-800 font-medium text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.berita.destroy', $berita) }}"
                                  onsubmit="return confirm('Hapus berita ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-medium">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-400">Belum ada berita</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('styles')
<style>
    .line-clamp-1 { display: -webkit-box; -webkit-line-clamp: 1; line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
</style>
@endpush
