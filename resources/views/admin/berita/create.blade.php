@extends('layouts.admin')

@section('title', 'Tambah Berita')
@section('page-title', 'Tambah Berita')

@section('content')

<div class="max-w-4xl">
    <div class="mb-4 sm:mb-6">
        <a href="{{ route('admin.berita.index') }}" class="text-teal-600 hover:text-teal-800 text-sm font-medium inline-flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Daftar Berita
        </a>
    </div>

    <form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">

            {{-- Main Fields --}}
            <div class="lg:col-span-2 space-y-4 sm:space-y-5">
                <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Konten Berita
                    </h3>

                    <div class="mb-4">
                        <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">Judul Berita <span class="text-red-500">*</span></label>
                        <input type="text" name="judul" value="{{ old('judul') }}" required
                               placeholder="Masukkan judul berita..."
                               class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-500 @error('judul') border-red-400 @enderror transition-colors">
                        @error('judul') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">Ringkasan</label>
                        <textarea name="ringkasan" rows="3"
                                  placeholder="Ringkasan singkat berita (opsional)..."
                                  class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-500 resize-none transition-colors">{{ old('ringkasan') }}</textarea>
                        @error('ringkasan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">Konten Berita <span class="text-red-500">*</span></label>
                        <textarea name="konten" id="konten" rows="12" required
                                  placeholder="Tulis konten berita di sini..."
                                  class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-teal-500 resize-y transition-colors font-mono text-sm @error('konten') border-red-400 @enderror">{{ old('konten') }}</textarea>
                        @error('konten') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Sidebar Fields --}}
            <div class="space-y-4 sm:space-y-5">
                {{-- Publish Settings --}}
                <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Pengaturan
                    </h3>

                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs sm:text-sm font-semibold text-gray-700">Kategori <span class="text-red-500">*</span></label>
                            <a href="{{ route('admin.kategori.index') }}" class="text-xs text-teal-600 hover:text-teal-800 font-medium">Kelola Kategori</a>
                        </div>
                        <select name="kategori" class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-500 transition-colors bg-white">
                            @forelse($kategoris as $kat)
                            <option value="{{ $kat->slug }}" {{ old('kategori') === $kat->slug ? 'selected' : '' }}>
                                {{ $kat->nama }}
                            </option>
                            @empty
                            <option value="umum">Umum</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <input type="checkbox" id="is_published" name="is_published" value="1"
                               {{ old('is_published') ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-gray-300 text-teal-600">
                        <label for="is_published" class="text-xs sm:text-sm font-medium text-gray-700">
                            Publikasikan sekarang
                        </label>
                    </div>
                </div>

                {{-- Thumbnail --}}
                <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Thumbnail
                    </h3>
                    <div id="thumbnail-preview" class="hidden mb-3 rounded-xl overflow-hidden aspect-video bg-gray-100">
                        <img id="preview-img" src="" alt="Preview" class="w-full h-full object-cover">
                    </div>
                    <label class="block cursor-pointer">
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 sm:p-5 text-center hover:border-teal-500 transition-colors">
                            <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <p class="text-xs sm:text-sm text-gray-600">Klik untuk upload gambar</p>
                            <p class="text-xs text-gray-400 mt-1">JPG, PNG, GIF (maks. 2MB)</p>
                        </div>
                        <input type="file" name="thumbnail" class="hidden" accept="image/*"
                               onchange="previewThumbnail(this)">
                    </label>
                    @error('thumbnail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Submit --}}
                <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 space-y-2.5">
                    <button type="submit" class="btn-primary w-full justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Berita
                    </button>
                    <a href="{{ route('admin.berita.index') }}" class="btn-secondary w-full justify-center text-center">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function previewThumbnail(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('thumbnail-preview').classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
