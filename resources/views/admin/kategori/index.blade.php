@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori')

@section('content')

<div class="flex items-center justify-between mb-5">
    <p class="text-gray-500 text-sm">{{ $kategoris->count() }} kategori tersedia</p>
    <a href="{{ route('admin.kategori.create') }}" class="btn-primary btn-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Kategori
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    @if($kategoris->isEmpty())
        <div class="py-16 text-center text-gray-400">
            <svg class="w-14 h-14 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            <p class="font-medium mb-1">Belum ada kategori</p>
            <a href="{{ route('admin.kategori.create') }}" class="text-teal-600 text-sm font-medium">Tambah sekarang &rarr;</a>
        </div>
    @else
        {{-- Mobile cards --}}
        <div class="sm:hidden divide-y divide-gray-100">
            @foreach($kategoris as $kategori)
            <div class="p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $kategori->nama }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">slug: {{ $kategori->slug }}</p>
                        @if($kategori->deskripsi)
                            <p class="text-sm text-gray-500 mt-1">{{ $kategori->deskripsi }}</p>
                        @endif
                        <p class="text-xs text-teal-600 mt-1 font-medium">{{ $kategori->beritas_count }} berita</p>
                    </div>
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <a href="{{ route('admin.kategori.edit', $kategori) }}"
                           class="text-teal-600 hover:text-teal-800 text-xs font-semibold">Edit</a>
                        @if($kategori->beritas_count === 0)
                        <form method="POST" action="{{ route('admin.kategori.destroy', $kategori) }}"
                              onsubmit="return confirm('Hapus kategori: {{ addslashes($kategori->nama) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold">Hapus</button>
                        </form>
                        @else
                            <span class="text-gray-300 text-xs">Hapus</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Desktop table --}}
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Nama</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Slug</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Deskripsi</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Jumlah Berita</th>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($kategoris as $kategori)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3 font-semibold text-gray-800">{{ $kategori->nama }}</td>
                        <td class="px-5 py-3 font-mono text-xs text-gray-400">{{ $kategori->slug }}</td>
                        <td class="px-5 py-3 text-gray-500 text-sm max-w-xs">{{ $kategori->deskripsi ?? '-' }}</td>
                        <td class="px-5 py-3">
                            <span class="badge">{{ $kategori->beritas_count }} berita</span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.kategori.edit', $kategori) }}"
                                   class="text-teal-600 hover:text-teal-800 text-xs font-semibold">Edit</a>
                                @if($kategori->beritas_count === 0)
                                <form method="POST" action="{{ route('admin.kategori.destroy', $kategori) }}"
                                      onsubmit="return confirm('Hapus kategori: {{ addslashes($kategori->nama) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold">Hapus</button>
                                </form>
                                @else
                                    <span class="text-gray-300 text-xs" title="Kategori digunakan oleh berita">Hapus</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
