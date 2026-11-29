@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')
@section('page-title', 'Kelola Pengumuman')

@section('content')

<div class="flex items-center justify-between gap-3 mb-5">
    <p class="text-gray-500 text-xs sm:text-sm">{{ $pengumumans->total() }} pengumuman ditemukan</p>
    <a href="{{ route('admin.pengumuman.create') }}" class="btn-primary btn-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Pengumuman
    </a>
</div>

<div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    {{-- Mobile Cards --}}
    <div class="sm:hidden divide-y divide-gray-100">
        @forelse($pengumumans as $pengumuman)
        <div class="p-4">
            <div class="flex items-start justify-between gap-2 mb-2">
                <p class="font-semibold text-gray-800 text-sm line-clamp-2 leading-snug">{{ $pengumuman->judul }}</p>
                @if($pengumuman->is_published)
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
                <div class="flex items-center gap-2.5 text-gray-500">
                    <span>{{ $pengumuman->created_at->format('d/m/Y') }}</span>
                    @if($pengumuman->lampiran)
                        <a href="{{ asset('storage/' . $pengumuman->lampiran) }}" target="_blank" class="text-teal-600 font-medium">Lampiran</a>
                    @endif
                </div>
                <div class="flex items-center gap-3 flex-shrink-0">
                    <a href="{{ route('admin.pengumuman.edit', $pengumuman) }}" class="text-teal-600 font-semibold">Edit</a>
                    <form method="POST" action="{{ route('admin.pengumuman.destroy', $pengumuman) }}"
                          onsubmit="return confirm('Hapus pengumuman ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 font-semibold">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="px-4 py-12 text-center text-gray-400 text-sm">
            Belum ada pengumuman. <a href="{{ route('admin.pengumuman.create') }}" class="text-teal-600 font-medium">Tambah sekarang &rarr;</a>
        </div>
        @endforelse
    </div>

    {{-- Desktop Table --}}
    <div class="hidden sm:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Judul</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Status</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Lampiran</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Tanggal</th>
                    <th class="text-left px-4 sm:px-6 py-3 font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($pengumumans as $pengumuman)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 sm:px-6 py-3.5 font-medium text-gray-800 max-w-xs">
                        <span class="line-clamp-2">{{ $pengumuman->judul }}</span>
                    </td>
                    <td class="px-4 sm:px-6 py-3.5">
                        @if($pengumuman->is_published)
                            <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Published
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Draft
                            </span>
                        @endif
                    </td>
                    <td class="px-4 sm:px-6 py-3.5">
                        @if($pengumuman->lampiran)
                            <a href="{{ asset('storage/' . $pengumuman->lampiran) }}" target="_blank"
                               class="text-teal-600 text-xs font-medium hover:text-teal-800 inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                </svg>
                                Ada
                            </a>
                        @else
                            <span class="text-gray-300 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-4 sm:px-6 py-3.5 text-gray-500 text-xs">{{ $pengumuman->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 sm:px-6 py-3.5">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.pengumuman.edit', $pengumuman) }}"
                               class="text-teal-600 hover:text-teal-800 text-xs font-medium inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.pengumuman.destroy', $pengumuman) }}"
                                  onsubmit="return confirm('Hapus pengumuman ini?')">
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
                    <td colspan="5" class="px-6 py-16 text-center text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                        Belum ada pengumuman. <a href="{{ route('admin.pengumuman.create') }}" class="text-teal-600 font-medium">Tambah sekarang &rarr;</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pengumumans->hasPages())
    <div class="p-4 sm:p-6 border-t border-gray-100">
        {{ $pengumumans->links() }}
    </div>
    @endif
</div>
@endsection
