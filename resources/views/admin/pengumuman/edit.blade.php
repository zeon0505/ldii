@extends('layouts.admin')

@section('title', 'Edit Pengumuman')
@section('page-title', 'Edit Pengumuman')

@section('content')

<div class="max-w-3xl">
    <div class="mb-4 sm:mb-6">
        <a href="{{ route('admin.pengumuman.index') }}" class="text-teal-600 hover:text-teal-800 text-sm font-medium inline-flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Daftar Pengumuman
        </a>
    </div>

    <form method="POST" action="{{ route('admin.pengumuman.update', $pengumuman) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="space-y-4 sm:space-y-5">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
                <h3 class="font-bold text-gray-800 text-sm sm:text-base mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                    Edit Pengumuman
                </h3>

                <div class="mb-4">
                    <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">Judul Pengumuman <span class="text-red-500">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul', $pengumuman->judul) }}" required
                           class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-500 transition-colors">
                    @error('judul') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">Isi Pengumuman <span class="text-red-500">*</span></label>
                    <textarea name="isi" rows="9" required
                              class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-500 resize-y transition-colors">{{ old('isi', $pengumuman->isi) }}</textarea>
                    @error('isi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">Lampiran</label>
                    @if($pengumuman->lampiran)
                    <div class="flex items-center gap-2.5 p-3 bg-teal-50 rounded-xl mb-2">
                        <svg class="w-4 h-4 text-teal-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                        </svg>
                        <a href="{{ asset('storage/' . $pengumuman->lampiran) }}" target="_blank"
                           class="text-teal-600 text-xs sm:text-sm font-medium hover:text-teal-800">Lihat lampiran saat ini</a>
                    </div>
                    <p class="text-xs text-gray-400 mb-2">Upload file baru untuk mengganti.</p>
                    @endif
                    <label class="block cursor-pointer">
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 text-center hover:border-teal-500 transition-colors">
                            <svg class="w-7 h-7 mx-auto mb-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                            </svg>
                            <p class="text-xs sm:text-sm text-gray-600">Upload lampiran baru (opsional)</p>
                        </div>
                        <input type="file" name="lampiran" class="hidden" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    </label>
                </div>

                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl mb-5">
                    <input type="checkbox" id="is_published" name="is_published" value="1"
                           {{ old('is_published', $pengumuman->is_published) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-gray-300 text-teal-600">
                    <label for="is_published" class="text-xs sm:text-sm font-medium text-gray-700">Publikasikan</label>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn-primary flex-1 sm:flex-initial justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Update Pengumuman
                    </button>
                    <a href="{{ route('admin.pengumuman.index') }}" class="btn-secondary flex-1 sm:flex-initial justify-center text-center">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
