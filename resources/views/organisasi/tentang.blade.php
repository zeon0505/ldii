@extends('layouts.app')

@section('title', 'Tentang LDII - DPD LDII Kabupaten Wonogiri')

@section('content')

<div class="gradient-teal text-white py-10 border-b border-teal-700">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 text-teal-200 text-xs mb-2">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a> <span>/</span>
            <span>Organisasi</span> <span>/</span>
            <span class="text-white">Tentang LDII</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold">Tentang LDII</h1>
        <p class="text-teal-100/90 text-sm mt-1">Sejarah, Motto, Visi, Misi, Strategi, Tujuan, Sasaran, dan Indikator Lembaga Dakwah Islam Indonesia</p>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 py-10 sm:py-12 space-y-8">

    {{-- Quick Navigation --}}
    <div class="flex flex-wrap gap-2">
        <a href="#sejarah" class="px-3.5 py-1.5 rounded-lg bg-white border border-gray-200 text-xs sm:text-sm font-medium text-gray-700 hover:border-teal-600 hover:text-teal-700 transition-colors">Sejarah</a>
        <a href="#motto" class="px-3.5 py-1.5 rounded-lg bg-white border border-gray-200 text-xs sm:text-sm font-medium text-gray-700 hover:border-teal-600 hover:text-teal-700 transition-colors">Motto LDII</a>
        <a href="#visi-misi" class="px-3.5 py-1.5 rounded-lg bg-white border border-gray-200 text-xs sm:text-sm font-medium text-gray-700 hover:border-teal-600 hover:text-teal-700 transition-colors">Visi, Misi &amp; Strategi</a>
        <a href="#tujuan-sasaran" class="px-3.5 py-1.5 rounded-lg bg-white border border-gray-200 text-xs sm:text-sm font-medium text-gray-700 hover:border-teal-600 hover:text-teal-700 transition-colors">Tujuan, Sasaran &amp; Indikator</a>
    </div>

    {{-- SEJARAH --}}
    <section id="sejarah" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 scroll-mt-20">
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-100">
            <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Sejarah</h2>
                <p class="text-xs text-gray-500">Legalitas dan Perjalanan Organisasi LDII</p>
            </div>
        </div>

        <div class="space-y-4 text-gray-700 text-sm sm:text-base leading-relaxed">
            <p>
                LDII adalah Lembaga Dakwah Islam Indonesia, merupakan organisasi kemasyarakatan yang resmi dan legal yang mengikuti ketentuan UU No. 8 tahun 1985 tentang Organisasi kemasyarakatan, serta pelaksanaannya meliputi PP No. 18 tahun 1986 dan Peraturan Menteri Dalam Negeri No. 5 tahun 1986.
            </p>
            <p>
                Lembaga Dakwah Islam Indonesia (LDII) memiliki Anggaran Dasar (AD) dan Anggaran Rumah Tangga (ART), Program kerja dan pengurus mulai dari tingkat Pusat sampai dengan tingkat Desa. LDII sudah tercatat di Badan Kesatuan Bangsa dan perlindungan Masyarakat (Bakesbang &amp; Linmas) Departemen Dalam Negeri.
            </p>

            {{-- Timeline highlights --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 my-6">
                <div class="p-4 rounded-xl bg-teal-50/70 border border-teal-100">
                    <span class="text-xs font-bold text-teal-700 uppercase tracking-wider">3 Januari 1972</span>
                    <h3 class="font-bold text-gray-900 mt-1 mb-1.5 text-sm">YAKARI</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Didirikan di Surabaya, Jawa Timur dengan nama Yayasan Karyawan Islam (YAKARI).
                    </p>
                </div>
                <div class="p-4 rounded-xl bg-teal-50/70 border border-teal-100">
                    <span class="text-xs font-bold text-teal-700 uppercase tracking-wider">MUBES Tahun 1981</span>
                    <h3 class="font-bold text-gray-900 mt-1 mb-1.5 text-sm">LEMKARI</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Pada musyawaroh besar (MUBES) YAKARI tahun 1981, nama YAKARI diganti menjadi Lembaga Karyawan Islam (LEMKARI).
                    </p>
                </div>
                <div class="p-4 rounded-xl bg-teal-50/70 border border-teal-100">
                    <span class="text-xs font-bold text-teal-700 uppercase tracking-wider">MUBES Tahun 1990</span>
                    <h3 class="font-bold text-gray-900 mt-1 mb-1.5 text-sm">LDII</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Sesuai arahan Jendral Rudini sebagai Mendagri waktu itu, nama LEMKARI (yang sama dengan akronim Lembaga Karate-Do Indonesia) diubah menjadi Lembaga Dakwah Islam Indonesia.
                    </p>
                </div>
            </div>

            <p>
                Dari data-data tersebut bahwa Lembaga Dakwah Islam Indonesia (LDII) adalah suatu organisasi yang betul-betul resmi dan legal diakui oleh pemerintah yang sah mengikuti peraturan pemerintah nomor. 18 tahun 1985 tentang organisasi kemasyarakatan.
            </p>
        </div>
    </section>

    {{-- MOTTO LDII --}}
    <section id="motto" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 scroll-mt-20">
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-100">
            <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Motto LDII</h2>
                <p class="text-xs text-gray-500">5 Motto berdasarkan Keputusan Munas IX LDII Tahun 2021 (KEP-6/MUNAS-IX/IV/2021) tertanggal 8 April 2021</p>
            </div>
        </div>

        <p class="text-gray-700 text-sm sm:text-base leading-relaxed mb-6">
            Motto LDII ada 5 (lima) motto, berdasarkan Keputusan Munas IX LDII Tahun 2021, Nomor: KEP-6/MUNAS-IX/IV/2021 tentang Anggaran Dasar dan Anggaran Rumah Tangga LDII Tahun 2021-2026 tertanggal 8 April 2021, yaitu:
        </p>

        <div class="space-y-4">
            @php
                $mottos = [
                    [
                        'no' => '1',
                        'surah' => 'Q.S. Yūsuf (12) Ayat 108',
                        'arab' => 'قُلْ هٰذِهٖ سَبِيْلِيْٓ اَدْعُوْٓا اِلَى اللّٰهِ ۗعَلٰى بَصِيْرَةٍ اَنَا۠ وَمَنِ اتَّبَعَنِيْ… ۗ١٠٨',
                        'arti' => '“Katakanlah Muhammad, inilah jalan (agamaku), aku dan orang–orang yang mengikutiku mengajak (manusia) ke jalan Allah dengan hujjah yang nyata….”',
                    ],
                    [
                        'no' => '2',
                        'surah' => 'Q.S. al-Naḥl (16) Ayat 125',
                        'arab' => 'اُدْعُ اِلٰى سَبِيْلِ رَبِّكَ بِالْحِكْمَةِ وَالْمَوْعِظَةِ الْحَسَنَةِ وَجَادِلْهُمْ بِالَّتِيْ هِيَ اَحْسَنُۗ ….الآية ١٢٥ا',
                        'arti' => '“Serulah (semua manusia) kepada jalannya Tuhanmu dengan hikmah dan pelajaran yang baik, dan bantahlah mereka dengan yang lebih baik”',
                    ],
                    [
                        'no' => '3',
                        'surah' => 'Q.S. Ali ‘Imrān [3] Ayat 104',
                        'arab' => 'وَلْتَكُنْ مِّنْكُمْ اُمَّةٌ يَّدْعُوْنَ اِلَى الْخَيْرِ وَيَأْمُرُوْنَ بِالْمَعْرُوْفِ وَيَنْهَوْنَ عَنِ الْمُنْكَرِ ۗ وَاُولٰۤىِٕكَ هُمُ الْمُفْلِحُوْنَ١٠٤',
                        'arti' => '“Dan hendaklah ada di antara kamu sekalian segolongan yang mengajak kepada kebajikan dan menyuruh pada yang ma’ruf dan mencegah dari yang munkar, mereka itulah orang-orang yang beruntung”',
                    ],
                    [
                        'no' => '4',
                        'surah' => 'QS. al-An‘ām (6) Ayat 135',
                        'arab' => 'قُلْ يٰقَوْمِ اعْمَلُوْا عَلٰى مَكَانَتِكُمْ اِنِّيْ عَامِلٌۚ …. الآية ١٣٥',
                        'arti' => '“Katakanlah Muhammad), Wahai kaumku beramallah kamu sekalian atas tempat kamu sekalian (semaksimal kemampuanmu), sesungguhnya aku orang yang beramal….”',
                    ],
                    [
                        'no' => '5',
                        'surah' => 'QS. al-Baqarah (2) Ayat 139',
                        'arab' => 'قُلْ اَتُحَاجُّوْنَنَا فِى اللّٰهِ وَهُوَ رَبُّنَا وَرَبُّكُمْۚ وَلَنَآ اَعْمَالُنَا وَلَكُمْ اَعْمَالُكُمْۚ وَنَحْنُ لَهٗ مُخْلِصُوْنَ ۙ١٣٩',
                        'arti' => '“Katakanlah Muhammad, apakah kalian membantah kepadaku dalam urusan Allah, sedangkan Dia adalah Tuhan kami dan Tuhan kalian, dan bagi kami amalan kami dan bagi kalian amalan kalian, dan kami adalah orang-orang yang Mukhlis kepada Allah.”',
                    ],
                ];
            @endphp

            @foreach($mottos as $motto)
            <div class="p-4 sm:p-5 rounded-xl bg-gray-50 border border-gray-100">
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-6 h-6 rounded-full bg-teal-700 text-white text-xs font-bold flex items-center justify-center flex-shrink-0">
                        {{ $motto['no'] }}
                    </span>
                    <h3 class="font-bold text-teal-800 text-sm sm:text-base">{{ $motto['surah'] }}</h3>
                </div>
                <p dir="rtl" lang="ar" class="text-right text-lg sm:text-xl leading-loose text-gray-900 font-serif bg-white p-3.5 rounded-lg border border-gray-100 mb-3">
                    {{ $motto['arab'] }}
                </p>
                <p class="text-gray-600 text-sm italic leading-relaxed">
                    {{ $motto['arti'] }}
                </p>
            </div>
            @endforeach
        </div>
    </section>

    {{-- VISI, MISI, STRATEGI --}}
    <section id="visi-misi" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 scroll-mt-20">
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-100">
            <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Visi, Misi, dan Strategi</h2>
                <p class="text-xs text-gray-500">Arah dan Langkah Perjuangan Organisasi</p>
            </div>
        </div>

        <div class="space-y-6">
            {{-- Visi & Misi --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="p-5 rounded-xl bg-teal-50/70 border border-teal-100">
                    <h3 class="text-sm font-bold text-teal-800 uppercase tracking-wider mb-2">A. Visi</h3>
                    <p class="text-gray-700 text-sm leading-relaxed">
                        “Menjadi organisasi dakwah Islam yang profesional dan berwawasan luas, mampu membangun potensi insani dalam mewujudkan manusia Indonesia yang melaksanakan ibadah kepada Allah, menjalankan tugas sebagai hamba Allah untuk memakmurkan bumi dan membangun masyarakat madani yang kompetitif berbasis kejujuran, amanah, hemat, dan kerja keras, rukun, kompak, dan dapat bekerjasama yang baik”
                    </p>
                </div>

                <div class="p-5 rounded-xl bg-teal-50/70 border border-teal-100">
                    <h3 class="text-sm font-bold text-teal-800 uppercase tracking-wider mb-2">B. Misi</h3>
                    <p class="text-gray-700 text-sm leading-relaxed">
                        “Memberikan kontribusi nyata dalam pembangunan bangsa dan negara melalui dakwah, pengkajian, pemahaman dan penerapan ajaran Islam yang dilakukan secara menyeluruh, berkesinambungan dan terintegrasi sesuai peran, posisi, tanggung jawab profesi sebagai komponen bangsa dalam wadah Negara Kesatuan Republik Indonesia (NKRI)”
                    </p>
                </div>
            </div>

            {{-- Strategi --}}
            <div>
                <h3 class="text-sm font-bold text-teal-800 uppercase tracking-wider mb-3">C. Strategi</h3>
                <p class="text-gray-600 text-sm mb-3">Untuk pencapaian MISI LDII tersebut akan dilakukan dengan strategi sebagai berikut:</p>
                <div class="space-y-2.5">
                    @foreach([
                        'Meningkatkan kualitas sumber daya manusia yang beriman, bertaqwa dan berakhlak mulia dan meningkatkan kualitas sumberdaya pembangunan yang memiliki etos kerja produktif dan professional, yang memiliki kemampuan menerapkan ilmu pengetahuan dan teknologi yang berwawasan lingkungan, dan berkemampuan manajemen;',
                        'Memberdayakan dan menggerakkan potensi sumberdaya manusia yang memiliki kompetensi informasi, ilmu pengetahuan dan teknologi, serta kemampuan untuk beramal sholih melakukan pengabdian masyarakat di bidang sosial budaya, ekonomi dan politik;',
                        'Menumbuhkembangkan kegiatan usaha dan kegiatan kewirausahaan dalam rangka pembenahan ekonomi umat sesuai tuntutan kebutuhan, baik pada sektor formal maupun informal melalui usaha bersama dan usaha koperasi, serta bentuk badan usaha lain;',
                        'Mendorong pembangunan masyarakat madani [civil society] yang kompetitif, dengan tetap mengembangkan sikap persaudaraan [ukhuwwah] sesama umat manusia, komunitas muslim, serta bangsa dan negara, sikap kepekaan dan kesetiakawanan sosial, dan sikap terhadap peningkatan kesadaran hak dan kewajiban sebagai warga negara, serta membangun dan memperkuat karakter bangsa;',
                        'Meningkatkan advokasi, penyadaran dan pemberdayaan masyarakat tentang pentingnya supremasi hukum, kewajiban azasi manusia [KAM], hak azasi manusia [HAM], dan tanggung-jawab azasi manusia [TAM] serta penanggulangan terhadap ancaman kepentingan publik dan perusakan lingkungan;',
                        'Meningkatkan advokasi, penyadaran dan pemberdayaan masyarakat tentang pentingnya supremasi hukum, kewajiban azasi manusia [KAM], hak azasi manusia [HAM], dan tanggung-jawab azasi manusia [TAM] serta penanggulangan terhadap ancaman kepentingan publik dan perusakan lingkungan.',
                    ] as $index => $strategi)
                    <div class="flex items-start gap-3 p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="w-6 h-6 rounded-md bg-teal-700 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">
                            {{ $index + 1 }}
                        </span>
                        <p class="text-gray-700 text-sm leading-relaxed">{{ $strategi }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- TUJUAN, SASARAN, INDIKATOR --}}
    <section id="tujuan-sasaran" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 scroll-mt-20">
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-100">
            <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Tujuan, Sasaran, dan Indikator</h2>
                <p class="text-xs text-gray-500">Target dan Ukuran Pencapaian Program LDII</p>
            </div>
        </div>

        <div class="space-y-6">
            {{-- Tujuan --}}
            <div class="p-5 rounded-xl bg-teal-50/70 border border-teal-100">
                <h3 class="text-sm font-bold text-teal-800 uppercase tracking-wider mb-2">A. Tujuan</h3>
                <p class="text-gray-700 text-sm sm:text-base leading-relaxed">
                    “Meningkatkan kualitas peradaban, hidup, harkat dan martabat kehidupan bermasyarakat, berbangsa, dan bernegara serta turut serta dalam pembangunan manusia Indonesia seutuhnya, yang dilandasi oleh keimanan dan ketakwaan kepada Tuhan Yang Maha Esa guna terwujudnya masyarakat madani yang demokratis dan berkeadilan sosial berdasarkan Pancasila, yang diridhoi Allah Subhanahu Wa ta’ala.”
                </p>
            </div>

            {{-- Sasaran & Indikator --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm font-bold text-teal-800 uppercase tracking-wider mb-3">B. Sasaran</h3>
                    <div class="space-y-2">
                        @foreach([
                            'Meningkatnya kegiatan dakwah Islam secara merata di seluruh tanah air;',
                            'Meningkatnya kualitas hidup masyarakat Islam secara merata;',
                            'Meningkatnya pemahaman dan penerapan nilai-nilai Islam secara merata;',
                            'Meningkatnya kualitas sumberdaya manusia masyarakat Islami;',
                            'Meningkatnya partisipasi masyarakat Islam dalam berbagai program pembangunan bangsa dan negara;',
                            'Meningkatnya kerukunan beragama dan kesetia-kawanan sosial.',
                        ] as $i => $sasaran)
                        <div class="flex items-start gap-2.5 p-3 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="w-5 h-5 rounded-full bg-teal-700 text-white text-[11px] font-bold flex items-center justify-center flex-shrink-0 mt-0.5">{{ $i + 1 }}</span>
                            <p class="text-gray-700 text-sm leading-relaxed">{{ $sasaran }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-teal-800 uppercase tracking-wider mb-3">C. Indikator</h3>
                    <div class="space-y-2">
                        @foreach([
                            'Indikator meningkatnya kegiatan dakwah Islam secara merata di seluruh tanah air;',
                            'Indikator meningkatnya kualitas hidup masyarakat Islam secara merata;',
                            'Indikator meningkatnya pemahaman dan penerapan nilai-nilai Islam secara merata;',
                            'Indikator meningkatnya kualitas sumberdaya manusia masyarakat Islami;',
                            'Indikator meningkatnya partisipasi masyarakat Islam dalam berbagai program pembangunan bangsa dan negara;',
                            'Indikator meningkatnya kerukunan beragama dan kesetiakawanan sosial.',
                        ] as $i => $indikator)
                        <div class="flex items-start gap-2.5 p-3 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="w-5 h-5 rounded-full bg-teal-700 text-white text-[11px] font-bold flex items-center justify-center flex-shrink-0 mt-0.5">{{ $i + 1 }}</span>
                            <p class="text-gray-700 text-sm leading-relaxed">{{ $indikator }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
