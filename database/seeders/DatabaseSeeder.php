<?php

namespace Database\Seeders;

use App\Models\Pengurus;
use App\Models\User;
use Illuminate\Database\Seeder;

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
