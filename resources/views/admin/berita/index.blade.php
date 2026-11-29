@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page-title', 'Kelola Berita')

@section('content')

<div class="flex items-center justify-between gap-3 mb-5">
    <p class="text-gray-500 text-xs sm:text-sm">{{ $beritas->total() }} berita ditemukan</p>
    <a href="{{ route('admin.berita.create') }}" class="btn-primary btn-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Berita
    </a>
</div>

<div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    {{-- Mobile Cards --}}
    <div class="sm:hidden divide-y divide-gray-100">
        @forelse($beritas as $berita)
        <div class="p-4 flex gap-3">
            <div class="w-16 h-14 rounded-lg overflow-hidden bg-teal-50 flex-shrink-0">
                @if($berita->thumbnail)
                    <img src="{{ asset('storage/' . $berita->thumbnail) }}" alt="" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full gradient-teal flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-gray-800 text-sm line-clamp-2 leading-snug">{{ $berita->judul }}</p>
                <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                    <span class="badge">{{ ucfirst($berita->kategori) }}</span>
                    @if($berita->is_published)
                        <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-[11px] font-semibold px-2 py-0.5 rounded-full">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Published
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 text-[11px] font-semibold px-2 py-0.5 rounded-full">
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Draft
                        </span>
                    @endif
                    <span class="text-xs text-gray-400">{{ $berita->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="flex items-center gap-3 mt-2 text-xs">
                    @if($berita->is_published)
                        <a href="{{ route('berita.show', $berita->slug) }}" target="_blank" class="text-blue-600 font-semibold">Lihat</a>
                    @endif
                    <a href="{{ route('admin.berita.edit', $berita) }}" class="text-teal-600 font-semibold">Edit</a>
                    <form method="POST" action="{{ route('admin.berita.destroy', $berita) }}"
                          onsubmit="return confirm('Yakin hapus berita: {{ addslashes($berita->judul) }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 font-semibold">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="px-4 py-12 text-center text-gray-400 text-sm">
            Belum ada berita. <a href="{{ route('admin.berita.create') }}" class="text-teal-600 font-medium">Tambah sekarang &rarr;</a>
        </div>
        @endforelse
    </div>

    {{-- Desktop Table --}}
    <div class="hidden sm:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Thumbnail</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Judul</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Kategori</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Status</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Tanggal</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($beritas as $berita)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 sm:px-6 py-3.5">
                        <div class="w-14 h-10 sm:w-16 sm:h-12 rounded-lg sm:rounded-xl overflow-hidden bg-teal-50">
                            @if($berita->thumbnail)
                                <img src="{{ asset('storage/' . $berita->thumbnail) }}" alt="" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full gradient-teal flex items-center justify-center text-white">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 sm:px-6 py-3.5 font-medium text-gray-800 max-w-xs">
                        <span class="line-clamp-2">{{ $berita->judul }}</span>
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
                            @if($berita->is_published)
                            <a href="{{ route('berita.show', $berita->slug) }}" target="_blank"
                               class="text-blue-600 hover:text-blue-800 text-xs font-medium inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Lihat
                            </a>
                            @endif
                            <a href="{{ route('admin.berita.edit', $berita) }}"
                               class="text-teal-600 hover:text-teal-800 text-xs font-medium inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.berita.destroy', $berita) }}"
                                  onsubmit="return confirm('Yakin hapus berita: {{ addslashes($berita->judul) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-medium inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                        Belum ada berita. <a href="{{ route('admin.berita.create') }}" class="text-teal-600 font-medium">Tambah sekarang &rarr;</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($beritas->hasPages())
    <div class="p-4 sm:p-6 border-t border-gray-100">
        {{ $beritas->links() }}
    </div>
    @endif
</div>
@endsection
