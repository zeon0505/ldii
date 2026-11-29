@extends('layouts.app')

@section('title', 'Susunan Pengurus - DPD LDII Kabupaten Wonogiri')

@section('content')

<div class="gradient-teal text-white py-10 border-b border-teal-700">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 text-teal-200 text-xs mb-2">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a> <span>/</span>
            <span>Organisasi</span> <span>/</span>
            <span class="text-white">Susunan Pengurus</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold">Susunan Pengurus</h1>
        <p class="text-teal-100/90 text-sm mt-1">Struktur Organisasi DPD LDII Kabupaten Wonogiri (41 Pengurus)</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-3 sm:px-4 py-8 sm:py-14">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-3 sm:p-10">

        {{-- ═══════════════════════ I. DEWAN PENASIHAT ═══════════════════════ --}}
        <div class="flex flex-col items-center">
            <span class="inline-block px-3.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold uppercase tracking-wider mb-6">
                Dewan Penasihat
            </span>

            {{-- Level 1: Ketua Dewan Penasehat --}}
            @include('organisasi.partials.pengurus-node', [
                'foto' => '1. K.H SUHARTO, S.Pd. (Ketua Dewan Penasehat).jpeg',
                'jabatan' => 'Ketua Dewan Penasehat',
                'nama' => 'K.H. Suharto, S.Pd.',
                'tier' => 'penasihat',
                'size' => 'lg',
            ])

            {{-- Connector vertical --}}
            <div class="w-0.5 h-5 sm:h-7 bg-gray-300 mt-1"></div>

            {{-- Horizontal branch bar --}}
            <div class="w-full max-w-3xl flex justify-center">
                <div class="w-2/3 h-0.5 bg-gray-300"></div>
            </div>

            {{-- Level 2: Wakil Ketua & Sekretaris Dewan Penasihat --}}
            <div class="grid grid-cols-3 gap-2 sm:gap-6 md:gap-8 w-full max-w-3xl">
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300"></div>
                    @include('organisasi.partials.pengurus-node', [
                        'foto' => '2. K.H. Suratmin, S.Sos. (Wakil Ketua Dewan Penasihat).jpeg',
                        'jabatan' => 'Wakil Ketua Dewan Penasihat',
                        'nama' => 'K.H. Suratmin, S.Sos.',
                        'tier' => 'penasihat',
                    ])
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300"></div>
                    @include('organisasi.partials.pengurus-node', [
                        'foto' => '3. K.H. Teguh Saroso, S.Pd. (Wakil Ketua Dewan Penasihat).jpeg',
                        'jabatan' => 'Wakil Ketua Dewan Penasihat',
                        'nama' => 'K.H. Teguh Saroso, S.Pd.',
                        'tier' => 'penasihat',
                    ])
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300"></div>
                    @include('organisasi.partials.pengurus-node', [
                        'foto' => '4. K.H. Kardi, S.I.P (Sekretaris Dewan Penasihat).jpeg',
                        'jabatan' => 'Sekretaris Dewan Penasihat',
                        'nama' => 'K.H. Kardi, S.I.P.',
                        'tier' => 'penasihat',
                    ])
                </div>
            </div>

            {{-- Connector vertical --}}
            <div class="w-0.5 h-5 sm:h-7 bg-gray-300 mt-4"></div>
            <div class="w-full max-w-3xl flex justify-center">
                <div class="w-2/3 h-0.5 bg-gray-300"></div>
            </div>

            {{-- Level 3: Anggota Dewan Penasihat --}}
            <div class="grid grid-cols-3 gap-2 sm:gap-6 md:gap-8 w-full max-w-3xl">
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300"></div>
                    @include('organisasi.partials.pengurus-node', [
                        'foto' => '5. K.H. Sunadi Ali Musthafa (Anggota Dewan Penasihat).jpeg',
                        'jabatan' => 'Anggota Dewan Penasihat',
                        'nama' => 'K.H. Sunadi Ali Musthafa',
                        'tier' => 'penasihat',
                    ])
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300"></div>
                    @include('organisasi.partials.pengurus-node', [
                        'foto' => '6. K.H. Muhammad Sunardi (Anggota Dewan Penasihat).jpeg',
                        'jabatan' => 'Anggota Dewan Penasihat',
                        'nama' => 'K.H. Muhammad Sunardi',
                        'tier' => 'penasihat',
                    ])
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300"></div>
                    @include('organisasi.partials.pengurus-node', [
                        'foto' => '7. H. Joko Santoso HP (Anggota Dewan Penasihat).jpeg',
                        'jabatan' => 'Anggota Dewan Penasihat',
                        'nama' => 'H. Joko Santoso HP',
                        'tier' => 'penasihat',
                    ])
                </div>
            </div>
        </div>

        {{-- Connector from Dewan Penasihat to Ketua DPD --}}
        <div class="flex flex-col items-center my-6">
            <div class="w-0.5 h-10 bg-gray-300"></div>
        </div>

        {{-- ═══════════════════════ II. PENGURUS HARIAN DPD ═══════════════════════ --}}
        <div class="flex flex-col items-center">
            <span class="inline-block px-3.5 py-1 rounded-full bg-teal-50 border border-teal-200 text-teal-800 text-xs font-bold uppercase tracking-wider mb-6">
                Pengurus Harian DPD
            </span>

            {{-- Level 4: Ketua DPD --}}
            @include('organisasi.partials.pengurus-node', [
                'foto' => '8. H. Sutoyo (Ketua DPD LDII Kab Wonogiri).jpeg',
                'jabatan' => 'Ketua DPD LDII Kab. Wonogiri',
                'nama' => 'H. Sutoyo',
                'tier' => 'pimpinan',
                'size' => 'lg',
            ])

            <div class="w-0.5 h-5 sm:h-7 bg-gray-300 mt-1"></div>
            <div class="w-full max-w-3xl flex justify-center">
                <div class="w-2/3 h-0.5 bg-gray-300"></div>
            </div>

            {{-- Level 5: Wakil Ketua DPD (3) --}}
            <div class="grid grid-cols-3 gap-2 sm:gap-6 md:gap-8 w-full max-w-3xl">
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300"></div>
                    @include('organisasi.partials.pengurus-node', [
                        'foto' => '9. H. Suryo Suminto (Wakil Ketua DPD).jpeg',
                        'jabatan' => 'Wakil Ketua DPD',
                        'nama' => 'H. Suryo Suminto',
                        'tier' => 'pimpinan',
                    ])
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300"></div>
                    @include('organisasi.partials.pengurus-node', [
                        'foto' => '10. H. Sarwo (Wakil Ketua DPD).png',
                        'jabatan' => 'Wakil Ketua DPD',
                        'nama' => 'H. Sarwo',
                        'tier' => 'pimpinan',
                    ])
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300"></div>
                    @include('organisasi.partials.pengurus-node', [
                        'foto' => '11. Agung Susanto, S.E. (Wakil Ketua DPD).jpeg',
                        'jabatan' => 'Wakil Ketua DPD',
                        'nama' => 'Agung Susanto, S.E.',
                        'tier' => 'pimpinan',
                    ])
                </div>
            </div>

            <div class="w-0.5 h-5 sm:h-7 bg-gray-300 mt-4"></div>
            <div class="w-full max-w-5xl flex justify-center">
                <div class="w-1/2 h-0.5 bg-gray-300"></div>
            </div>

            {{-- Level 6: Sekretaris & Bendahara (2 branches side by side) --}}
            <div class="grid grid-cols-2 gap-3 sm:gap-8 lg:gap-10 w-full max-w-5xl">
                {{-- Branch Sekretaris --}}
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300"></div>
                    @include('organisasi.partials.pengurus-node', [
                        'foto' => '12. Nur Wahid Abdurrohim (Sekretaris DPD).jpeg',
                        'jabatan' => 'Sekretaris DPD',
                        'nama' => 'Nur Wahid Abdurrohim',
                        'tier' => 'sekben',
                    ])
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300 mt-1"></div>
                    <div class="w-full max-w-md flex justify-center">
                        <div class="w-1/2 h-0.5 bg-gray-300"></div>
                    </div>
                    <div class="grid grid-cols-2 gap-1.5 sm:gap-6 w-full max-w-md">
                        <div class="flex flex-col items-center">
                            <div class="w-0.5 h-4 sm:h-5 bg-gray-300"></div>
                            @include('organisasi.partials.pengurus-node', [
                                'foto' => '13. Ibnu Asmoro D A Y, S.Sos. (Wakil Sekretaris DPD).jpeg',
                                'jabatan' => 'Wakil Sekretaris DPD',
                                'nama' => 'Ibnu Asmoro D A Y, S.Sos.',
                                'tier' => 'sekben',
                            ])
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-0.5 h-4 sm:h-5 bg-gray-300"></div>
                            @include('organisasi.partials.pengurus-node', [
                                'foto' => '14. Sunarno, S.Pd. (Wakil Sekretaris DPD).jpeg',
                                'jabatan' => 'Wakil Sekretaris DPD',
                                'nama' => 'Sunarno, S.Pd.',
                                'tier' => 'sekben',
                            ])
                        </div>
                    </div>
                </div>

                {{-- Branch Bendahara --}}
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300"></div>
                    @include('organisasi.partials.pengurus-node', [
                        'foto' => '15. Dwi Kurniawan, S.E. (Bendahara DPD).jpeg',
                        'jabatan' => 'Bendahara DPD',
                        'nama' => 'Dwi Kurniawan, S.E.',
                        'tier' => 'sekben',
                    ])
                    <div class="w-0.5 h-4 sm:h-6 bg-gray-300 my-1"></div>
                    @include('organisasi.partials.pengurus-node', [
                        'foto' => '16. H. Aris Setiawan, S.H. (Wakil Bendahara DPD).jpeg',
                        'jabatan' => 'Wakil Bendahara DPD',
                        'nama' => 'H. Aris Setiawan, S.H.',
                        'tier' => 'sekben',
                    ])
                </div>
            </div>
        </div>

        {{-- Connector to Bagian-Bagian --}}
        <div class="flex flex-col items-center my-8">
            <div class="w-0.5 h-10 bg-gray-300"></div>
            <div class="w-full h-0.5 bg-gray-300"></div>
        </div>

        {{-- ═══════════════════════ III. BAGIAN-BAGIAN (17–41) ═══════════════════════ --}}
        <div class="text-center mb-8">
            <span class="inline-block px-3.5 py-1 rounded-full bg-gray-100 border border-gray-200 text-gray-800 text-xs font-bold uppercase tracking-wider">
                Bagian-Bagian DPD LDII Kabupaten Wonogiri
            </span>
        </div>

        @php
            $bagians = [
                [
                    'title' => 'Bagian Organisasi, Kaderisasi & Keanggotaan',
                    'ketua' => ['foto' => '17. Drs. Djumino Ariesdianto, M.M. (Ketua Bagian Organisasi, Kaderisasi dan Keanggotaan DPD).jpeg', 'nama' => 'Drs. Djumino Ariesdianto, M.M.', 'jabatan' => 'Ketua Bagian Organisasi, Kaderisasi & Keanggotaan'],
                    'anggota' => [
                        ['foto' => '18. H. Panji Kusumaningrum, S.T.P. (Anggota Bagian Organisasi, Kaderisasi dan Keanggotaan).jpeg', 'nama' => 'H. Panji Kusumaningrum, S.T.P.', 'jabatan' => 'Anggota Bagian'],
                    ],
                ],
                [
                    'title' => 'Bagian Pendidikan Keagamaan & Dakwah',
                    'ketua' => ['foto' => '19. H. Suyatno (Ketua Bagian Pendidikan Keagamaan dan Dakwah).png', 'nama' => 'H. Suyatno', 'jabatan' => 'Ketua Bagian Pendidikan Keagamaan & Dakwah'],
                    'anggota' => [
                        ['foto' => '20. Marsudi (Anggota Bagian Pendidikan Keagamaan dan Dakwah).jpeg', 'nama' => 'Marsudi', 'jabatan' => 'Anggota Bagian'],
                    ],
                ],
                [
                    'title' => 'Bagian Pendidikan Umum & Pelatihan',
                    'ketua' => ['foto' => '21. Dony Purnomo, S.Pd. (Ketua Bagian Pendidikan Umum dan Pelatihan).jpeg', 'nama' => 'Dony Purnomo, S.Pd.', 'jabatan' => 'Ketua Bagian Pendidikan Umum & Pelatihan'],
                    'anggota' => [
                        ['foto' => '22. Giri Ubaid Hasan, S.Pd. (Anggota Bagian Pendidikan Umum dan Pelatihan).jpeg', 'nama' => 'Giri Ubaid Hasan, S.Pd.', 'jabatan' => 'Anggota Bagian'],
                    ],
                ],
                [
                    'title' => 'Bagian Pengabdian Masyarakat',
                    'ketua' => ['foto' => '23. Susilo, S.Pd. (Ketua Bagian Pengabdian Masyarakat).jpeg', 'nama' => 'Susilo, S.Pd.', 'jabatan' => 'Ketua Bagian Pengabdian Masyarakat'],
                    'anggota' => [
                        ['foto' => '24. Sularjo, S.I.P. (Anggota Bagian Pengabdian Masyarakat).jpeg', 'nama' => 'Sularjo, S.I.P.', 'jabatan' => 'Anggota Bagian'],
                    ],
                ],
                [
                    'title' => 'Bagian Pemuda, Kepanduan, Olahraga & Seni Budaya',
                    'ketua' => ['foto' => '25. Richy Gunawan, S.Pd. (Ketua Bagian Pemuda, Kepanduan, Olahraga dan Seni Budaya).jpeg', 'nama' => 'Richy Gunawan, S.Pd.', 'jabatan' => 'Ketua Bagian Pemuda, Kepanduan, Olahraga & Seni Budaya'],
                    'anggota' => [
                        ['foto' => '26. Dawud Adi Zainuri, S.Pd. (Anggota Bagian Pemuda, Kepanduan, Olahraga dan Seni Budaya).jpeg', 'nama' => 'Dawud Adi Zainuri, S.Pd.', 'jabatan' => 'Anggota Bagian'],
                    ],
                ],
                [
                    'title' => 'Bagian Hubungan Antar Lembaga',
                    'ketua' => ['foto' => '27. H. Yusuf Sabila Rosyada, S.E. (Ketua Bagian Hubungan Antar Lembaga).png', 'nama' => 'H. Yusuf Sabila Rosyada, S.E.', 'jabatan' => 'Ketua Bagian Hubungan Antar Lembaga'],
                    'anggota' => [
                        ['foto' => '28. H. M Nur Wahid, S.I.P. (Anggota Bagian Hubungan Antar Lembaga).jpeg', 'nama' => 'H. M Nur Wahid, S.I.P.', 'jabatan' => 'Anggota Bagian'],
                    ],
                ],
                [
                    'title' => 'Bagian Komunikasi, Informasi & Media',
                    'ketua' => ['foto' => '29. Anwar Musthofa Luthfi, S.Sos. (Ketua Bagian Komunikasi, Informasi dan Media).jpeg', 'nama' => 'Anwar Musthofa Luthfi, S.Sos.', 'jabatan' => 'Ketua Bagian Komunikasi, Informasi & Media'],
                    'anggota' => [
                        ['foto' => '30. Fatah Ihsan Aziz Ibrahim, S.E. (Anggota Bagian Komunikasi, Informasi dan Media).jpeg', 'nama' => 'Fatah Ihsan Aziz Ibrahim, S.E.', 'jabatan' => 'Anggota Bagian'],
                    ],
                ],
                [
                    'title' => 'Bagian IPTEK, Sumberdaya Alam & Lingkungan Hidup',
                    'ketua' => ['foto' => '31. Cahyono Triyatmoko, A.Md. (Ketua Bagian IPTEK, Sumberdaya Alam dan Lingkungan Hidup).jpeg', 'nama' => 'Cahyono Triyatmoko, A.Md.', 'jabatan' => 'Ketua Bagian IPTEK, SDA & Lingkungan Hidup'],
                    'anggota' => [
                        ['foto' => '32. Suyato (Anggota Bagian IPTEK, Sumberdaya Alam dan Lingkungan Hidup).jpeg', 'nama' => 'Suyato', 'jabatan' => 'Anggota Bagian'],
                    ],
                ],
                [
                    'title' => 'Bagian Ekonomi & Pemberdayaan Masyarakat',
                    'ketua' => ['foto' => '33. Giyato, S.E (Ketua Bagian Ekonomi dan Pemberdayaan Masyarakat).jpeg', 'nama' => 'Giyato, S.E.', 'jabatan' => 'Ketua Bagian Ekonomi & Pemberdayaan Masyarakat'],
                    'anggota' => [
                        ['foto' => '34. Khoirul Hidayat, S.E. (Anggota Bagian Ekonomi dan Pemberdayaan Masyarakat).png', 'nama' => 'Khoirul Hidayat, S.E.', 'jabatan' => 'Anggota Bagian'],
                    ],
                ],
                [
                    'title' => 'Bagian Hukum & Hak Asasi Manusia',
                    'ketua' => ['foto' => '35. Eko Priyanto, A.Md. (Ketua Bagian Hukum dan Hak Asasi Manusia).jpeg', 'nama' => 'Eko Priyanto, A.Md.', 'jabatan' => 'Ketua Bagian Hukum & HAM'],
                    'anggota' => [
                        ['foto' => '36. Royan Ahila Firdaus, S.H. (Anggota Bagian Hukum dan Hak Asasi Manusia).jpeg', 'nama' => 'Royan Ahila Firdaus, S.H.', 'jabatan' => 'Anggota Bagian'],
                    ],
                ],
                [
                    'title' => 'Bagian Teknologi Informatika & Aplikasi Telematika',
                    'ketua' => ['foto' => '37. Masminto (Ketua Bagian Teknologi Informatika dan Aplikasi Telematika).png', 'nama' => 'Masminto', 'jabatan' => 'Ketua Bagian TI & Aplikasi Telematika'],
                    'anggota' => [
                        ['foto' => '38. Sularno (Anggot Bagian Teknologi Informatika dan Aplikasi Telematika).jpeg', 'nama' => 'Sularno', 'jabatan' => 'Anggota Bagian'],
                    ],
                ],
                [
                    'title' => 'Bagian Pemberdayaan Perempuan & Kesejahteraan Keluarga',
                    'ketua' => ['foto' => '39. Ardillah Agnaina Aulia, S.Sos. (Ketua Bagian Pemberdayaan Perempuan dan Kesejahteraan Keluarga).jpeg', 'nama' => 'Ardillah Agnaina Aulia, S.Sos.', 'jabatan' => 'Ketua Bagian Pemberdayaan Perempuan & KK'],
                    'anggota' => [
                        ['foto' => '40. Krisna Mona Fitria, S.Pd. (Anggota Bagian Pemberdayaan Perempuan dan Kesejahteraan Keluarga).jpeg', 'nama' => 'Krisna Mona Fitria, S.Pd.', 'jabatan' => 'Anggota Bagian'],
                        ['foto' => '41. Hj. Miftah Fitriani, S.Pd.SD. (Anggota Bagian Pemberdayaan Perempuan dan Kesejahteraan Keluarga).jpeg', 'nama' => 'Hj. Miftah Fitriani, S.Pd.SD.', 'jabatan' => 'Anggota Bagian'],
                    ],
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($bagians as $bagian)
            <div class="p-5 rounded-2xl bg-gray-50/80 border border-gray-200 flex flex-col items-center">
                <p class="text-[11px] font-bold text-teal-800 uppercase tracking-wider text-center mb-4 pb-2 border-b border-gray-200 w-full">
                    {{ $bagian['title'] }}
                </p>

                {{-- Ketua Bagian --}}
                @include('organisasi.partials.pengurus-node', [
                    'foto' => $bagian['ketua']['foto'],
                    'jabatan' => $bagian['ketua']['jabatan'],
                    'nama' => $bagian['ketua']['nama'],
                    'tier' => 'bagian',
                ])

                {{-- Connector --}}
                <div class="w-0.5 h-6 bg-gray-300 my-1"></div>

                @if(count($bagian['anggota']) > 1)
                    <div class="w-full flex justify-center">
                        <div class="w-1/2 h-0.5 bg-gray-300"></div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 sm:gap-4 w-full">
                        @foreach($bagian['anggota'] as $anggota)
                        <div class="flex flex-col items-center">
                            <div class="w-0.5 h-5 bg-gray-300"></div>
                            @include('organisasi.partials.pengurus-node', [
                                'foto' => $anggota['foto'],
                                'jabatan' => $anggota['jabatan'],
                                'nama' => $anggota['nama'],
                                'tier' => 'bagian',
                            ])
                        </div>
                        @endforeach
                    </div>
                @else
                    @foreach($bagian['anggota'] as $anggota)
                        @include('organisasi.partials.pengurus-node', [
                            'foto' => $anggota['foto'],
                            'jabatan' => $anggota['jabatan'],
                            'nama' => $anggota['nama'],
                            'tier' => 'bagian',
                        ])
                    @endforeach
                @endif
            </div>
            @endforeach
        </div>

    </div>
</div>
@endsection
