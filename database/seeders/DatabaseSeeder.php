<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Pengumuman;
use App\Models\Pengurus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::where('email', 'admin@ldii.com')->delete();
        User::updateOrCreate(
            ['email' => 'dpdldiiwng2023@gmail.com'],
            [
                'name' => 'Admin LDII',
                'password' => bcrypt('dpdldiiwng354'),
            ]
        );

        // Default Kategori
        foreach (['Umum', 'Dakwah', 'Pendidikan', 'Ekonomi', 'Kesehatan', 'Lingkungan', 'Sosial'] as $namaKategori) {
            Kategori::firstOrCreate(
                ['slug' => Str::slug($namaKategori)],
                ['nama' => $namaKategori]
            );
        }

        // Sample Berita
        $beritas = [
            [
                'judul' => 'Tabligh Akbar DPD LDII Kabupaten Wonogiri Memperingati Tahun Baru Islam',
                'ringkasan' => 'DPD LDII Kabupaten Wonogiri menggelar tabligh akbar yang dihadiri ribuan warga dalam rangka memperingati Tahun Baru Islam 1446 H.',
                'konten' => "DPD LDII Kabupaten Wonogiri sukses menggelar Tabligh Akbar dalam rangka memperingati Tahun Baru Islam 1446 Hijriah.\n\nAcara yang berlangsung di Alun-alun Wonogiri ini dihadiri oleh ribuan warga dari berbagai penjuru Kabupaten Wonogiri. Tabligh Akbar ini menghadirkan ustadz-ustadz terkemuka dari LDII Pusat.\n\nKetua DPD LDII Kabupaten Wonogiri menyampaikan sambutan hangat kepada seluruh peserta dan menekankan pentingnya semangat hijrah dalam kehidupan sehari-hari.\n\nAcara berlangsung dengan khidmat dan penuh semangat keislaman.",
                'kategori' => 'dakwah',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'judul' => 'Program Beasiswa LDII untuk Generasi Penerus Bangsa',
                'ringkasan' => 'LDII Wonogiri membuka program beasiswa bagi pelajar berprestasi yang kurang mampu secara ekonomi.',
                'konten' => "Lembaga Dakwah Islam Indonesia (LDII) DPD Kabupaten Wonogiri kembali membuka program beasiswa untuk tahun ajaran baru.\n\nProgram ini ditujukan kepada siswa-siswi berprestasi dari keluarga yang kurang mampu secara ekonomi. Beasiswa mencakup biaya pendidikan, buku, dan kebutuhan sekolah lainnya.\n\nPendaftaran dapat dilakukan mulai tanggal 1 hingga 30 bulan ini di kantor DPD LDII Wonogiri atau melalui pengurus PAC masing-masing.\n\nSyarat pendaftaran: fotocopy rapor, surat keterangan tidak mampu, dan formulir yang bisa diunduh di website ini.",
                'kategori' => 'pendidikan',
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
            [
                'judul' => 'Bakti Sosial LDII Wonogiri: Bersih Lingkungan dan Pembagian Sembako',
                'ringkasan' => 'Ratusan kader LDII Wonogiri turun ke jalan dalam kegiatan bakti sosial membersihkan lingkungan dan membagikan sembako kepada warga.',
                'konten' => "Ratusan kader LDII Kabupaten Wonogiri bersama-sama turun ke masyarakat dalam kegiatan bakti sosial yang digelar setiap triwulan.\n\nKegiatan dimulai dengan bersih-bersih lingkungan di beberapa titik strategis di Wonogiri, dilanjutkan dengan pembagian 500 paket sembako kepada warga yang membutuhkan.\n\nKetua Panitia Baksos menyampaikan bahwa kegiatan ini merupakan wujud nyata kepedulian LDII kepada masyarakat sekitar.\n\nKegiatan berlangsung meriah dan mendapat sambutan positif dari masyarakat setempat.",
                'kategori' => 'sosial',
                'is_published' => true,
                'published_at' => now()->subDays(15),
            ],
        ];

        foreach ($beritas as $berita) {
            Berita::firstOrCreate(
                ['slug' => Str::slug($berita['judul'])],
                $berita
            );
        }

        // Sample Pengumuman
        $pengumumans = [
            [
                'judul' => 'Pengumuman: Jadwal Pengajian Rutin Bulanan DPD LDII Wonogiri',
                'isi' => "Assalamu'alaikum Warahmatullahi Wabarakatuh,\n\nDengan hormat, DPD LDII Kabupaten Wonogiri memberitahukan bahwa Pengajian Rutin Bulanan akan dilaksanakan pada:\n\n📅 Hari/Tanggal: Ahad, 1 Desember 2026\n⏰ Waktu: Pukul 08.00 - 12.00 WIB\n📍 Tempat: Masjid Al-Hidayah, Bulusulur, Wonogiri\n👤 Pemateri: Ustadz H. Ahmad Fauzi\n\nTema: \"Membangun Keluarga Sakinah Mawaddah Warahmah\"\n\nSeluruh anggota dan simpatisan LDII Wonogiri dihimbau untuk hadir. Mohon sebarkan informasi ini kepada anggota lainnya.\n\nBarakallahu fiikum.",
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'judul' => 'Pemberitahuan: Rapat Pleno DPD LDII Kabupaten Wonogiri',
                'isi' => "Assalamu'alaikum Warahmatullahi Wabarakatuh,\n\nDengan ini diberitahukan kepada seluruh Pengurus DPD, PAC, dan PC LDII Kabupaten Wonogiri bahwa akan diadakan Rapat Pleno.\n\n📅 Hari/Tanggal: Sabtu, 7 Desember 2026\n⏰ Waktu: Pukul 09.00 WIB - Selesai\n📍 Tempat: Sekretariat DPD LDII Wonogiri\n\nAgenda:\n1. Evaluasi program kerja semester II\n2. Perencanaan program tahun 2027\n3. Laporan keuangan\n4. Lain-lain\n\nSeluruh pengurus WAJIB hadir. Konfirmasi kehadiran paling lambat H-2 kepada Sekretaris DPD.\n\nBarakallahu fiikum.",
                'is_published' => true,
                'published_at' => now()->subDays(7),
            ],
        ];

        foreach ($pengumumans as $pengumuman) {
            Pengumuman::firstOrCreate(
                ['judul' => $pengumuman['judul']],
                $pengumuman
            );
        }

        // Sample Pengurus
        $pengurusList = [
            ['nama' => 'H. Suyatno, S.Pd.', 'jabatan' => 'Ketua DPD', 'urutan' => 1],
            ['nama' => 'Drs. Budi Santoso', 'jabatan' => 'Wakil Ketua I', 'urutan' => 2],
            ['nama' => 'Ir. Haryono', 'jabatan' => 'Wakil Ketua II', 'urutan' => 3],
            ['nama' => 'Ahmad Mujahid, S.T.', 'jabatan' => 'Sekretaris', 'urutan' => 4],
            ['nama' => 'Sri Wahyuni, S.E.', 'jabatan' => 'Wakil Sekretaris', 'urutan' => 5],
            ['nama' => 'H. Sutrisno', 'jabatan' => 'Bendahara', 'urutan' => 6],
            ['nama' => 'Dwi Rahayu, S.Pd.', 'jabatan' => 'Wakil Bendahara', 'urutan' => 7],
            ['nama' => 'Ustadz Fauzi Al-Hafidz', 'jabatan' => 'Bidang Dakwah', 'urutan' => 8],
        ];

        foreach ($pengurusList as $pengurus) {
            Pengurus::firstOrCreate(
                ['nama' => $pengurus['nama']],
                $pengurus
            );
        }
    }
}
