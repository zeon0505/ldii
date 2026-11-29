@extends('layouts.app')

@section('title', 'Beranda - DPD LDII Kabupaten Wonogiri')

@section('content')

{{-- ═══════════════════ HERO SECTION ═══════════════════ --}}
<section class="gradient-teal text-white border-b border-teal-700">
    <div class="max-w-7xl mx-auto px-4 py-16 md:py-20">
        <div class="max-w-3xl">
            <p class="text-teal-200 text-xs font-semibold uppercase tracking-widest mb-3">
                Website Resmi DPD LDII Kabupaten Wonogiri
            </p>
            <h1 class="text-3xl md:text-5xl font-bold leading-tight mb-4 tracking-tight">
                Lembaga Dakwah Islam Indonesia
            </h1>
            <p class="text-teal-100/90 text-base md:text-lg leading-relaxed mb-8">
                Berdedikasi untuk dakwah Islam yang santun dan rahmatan lil alamin,
                berdasarkan Al-Qur'an dan As-Sunnah, untuk Kabupaten Wonogiri yang lebih baik.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('organisasi.tentang') }}" class="bg-white text-teal-900 hover:bg-teal-50 font-semibold px-5 py-2.5 rounded-lg transition-colors text-sm inline-flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Tentang LDII</span>
                </a>
                <a href="{{ route('berita.index') }}" class="bg-transparent border border-white/40 text-white hover:bg-white/10 font-semibold px-5 py-2.5 rounded-lg transition-colors text-sm inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    <span>Baca Berita</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════ BERITA CAROUSEL ═══════════════════ --}}
<section class="py-14 bg-white overflow-x-hidden">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <h2 class="section-title">Berita Terkini</h2>
                <p class="section-subtitle mb-0">Informasi dan kabar terbaru dari DPD LDII Kabupaten Wonogiri</p>
            </div>
            @if($beritas->isNotEmpty())
            <a href="{{ route('berita.index') }}" class="text-teal-700 hover:text-teal-900 font-semibold text-sm inline-flex items-center gap-1.5">
                <span>Lihat Semua Berita</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endif
        </div>

        @if($beritas->isNotEmpty())
        <div class="swiper berita-swiper" data-count="{{ $beritas->count() }}">
            <div class="swiper-wrapper pb-10">
                @foreach($beritas as $berita)
                <div class="swiper-slide h-auto">
                    <a href="{{ route('berita.show', $berita->slug) }}" class="card-news flex flex-col h-full group">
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
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
        @else
        <div class="text-center py-12 border border-dashed border-gray-200 rounded-xl text-gray-400">
            <p class="text-sm font-medium">Belum ada berita yang dipublikasikan.</p>
        </div>
        @endif
    </div>
</section>

{{-- ═══════════════════ PENGUMUMAN TERBARU ═══════════════════ --}}
<section class="py-14 gradient-teal-light border-t border-teal-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <h2 class="section-title">Pengumuman Terbaru</h2>
                <p class="section-subtitle mb-0">Pengumuman resmi dari DPD LDII Kabupaten Wonogiri</p>
            </div>
            @if($pengumumans->isNotEmpty())
            <a href="{{ route('pengumuman.index') }}" class="text-teal-700 hover:text-teal-900 font-semibold text-sm inline-flex items-center gap-1.5">
                <span>Lihat Semua Pengumuman</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endif
        </div>

        @if($pengumumans->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($pengumumans as $pengumuman)
            <div class="card p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-start gap-3 mb-3">
                        <div class="w-9 h-9 bg-teal-50 text-teal-700 rounded-lg flex items-center justify-center flex-shrink-0 border border-teal-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-gray-400">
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
                            <h3 class="font-bold text-gray-900 text-base mt-1 line-clamp-2">
                                {{ $pengumuman->judul }}
                            </h3>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm line-clamp-3 mb-4">
                        {{ strip_tags($pengumuman->isi) }}
                    </p>
                </div>
                <a href="{{ route('pengumuman.show', $pengumuman) }}"
                   class="text-teal-700 text-xs font-semibold hover:text-teal-900 inline-flex items-center gap-1">
                    <span>Baca selengkapnya</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 bg-white border border-dashed border-gray-200 rounded-xl text-gray-400">
            <p class="text-sm font-medium">Belum ada pengumuman.</p>
        </div>
        @endif
    </div>
</section>

@endsection

@push('styles')
<style>
    .berita-swiper .swiper-button-prev,
    .berita-swiper .swiper-button-next {
        top: 42% !important;
        width: 36px;
        height: 36px;
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.92);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14);
        color: #0f766e !important;
        transition: transform 0.2s ease, background-color 0.2s ease;
    }
    .berita-swiper .swiper-button-prev:hover,
    .berita-swiper .swiper-button-next:hover {
        background: #ffffff;
        transform: scale(1.06);
    }
    .berita-swiper .swiper-button-prev::after,
    .berita-swiper .swiper-button-next::after {
        font-size: 0.95rem !important;
        font-weight: 700;
    }
    .berita-swiper.is-auto-gliding .swiper-wrapper {
        transition-timing-function: linear !important;
    }

    @media (max-width: 639px) {
        .berita-swiper {
            overflow: visible;
            padding-left: 4px;
            padding-right: 4px;
        }
        .berita-swiper .swiper-button-prev {
            left: 4px !important;
        }
        .berita-swiper .swiper-button-next {
            right: 4px !important;
        }
        .berita-swiper .swiper-slide {
            transform: scale(0.88);
            opacity: 0.65;
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.5s ease;
            transform-origin: center center;
        }
        .berita-swiper .swiper-slide-active {
            transform: scale(1);
            opacity: 1;
            z-index: 2;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    const beritaSwiperEl = document.querySelector('.berita-swiper');
    if (beritaSwiperEl) {
        const slideCount = parseInt(beritaSwiperEl.dataset.count || '0', 10);
        const autoSpeed = 4000;
        const manualSpeed = 450;

        beritaSwiperEl.classList.add('is-auto-gliding');

        const beritaSwiper = new Swiper(beritaSwiperEl, {
            slidesPerView: 1.22,
            centeredSlides: true,
            spaceBetween: 12,
            speed: autoSpeed,
            loop: slideCount > 3,
            rewind: slideCount > 1 && slideCount <= 3,
            autoplay: slideCount > 1 ? {
                delay: 0,
                disableOnInteraction: true,
                pauseOnMouseEnter: true,
            } : false,
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    centeredSlides: false,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 3,
                    centeredSlides: false,
                    spaceBetween: 20,
                },
            },
            on: {
                touchStart(swiper) {
                    stopAutoGlide(swiper);
                },
            },
        });

        function stopAutoGlide(swiper) {
            beritaSwiperEl.classList.remove('is-auto-gliding');
            swiper.params.speed = manualSpeed;
            if (swiper.autoplay && swiper.autoplay.running) {
                swiper.autoplay.stop();
            }
        }

        beritaSwiperEl.querySelectorAll('.swiper-button-prev, .swiper-button-next, .swiper-pagination').forEach((el) => {
            el.addEventListener('click', () => stopAutoGlide(beritaSwiper));
        });
    }
</script>
@endpush
