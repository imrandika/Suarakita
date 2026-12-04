<?php

namespace Database\Seeders;

use App\Models\Kandidat;
use App\Models\Pemilih;
use App\Models\PeriodePemilihan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'panitia@pemira.ac.id'],
            [
                'name' => 'Panitia SuaraKita',
                'password' => Hash::make('PasswordPanitia123!'),
                'role' => 'admin',
            ]
        );

        $periode = PeriodePemilihan::firstOrCreate(
            ['nama_periode' => 'Pemilihan Lurah 2026'],
            [
                'status' => 'aktif',
                'tanggal_mulai' => now()->toDateString(),
                'tanggal_selesai' => now()->addDays(14)->toDateString(),
            ]
        );

        Kandidat::firstOrCreate(
            ['id_periode' => $periode->id_periode, 'no_urut' => 1],
            [
                'nama_kandidat' => 'Imran Dika',
                'visi' => 'Mewujudkan tata kelola desa yang transparan, digital, dan melayani.',
                'misi' => "Digitalisasi layanan administrasi warga\nPemberdayaan ekonomi dan UMKM desa\nTransparansi anggaran berbasis partisipasi",
            ]
        );

        Kandidat::firstOrCreate(
            ['id_periode' => $periode->id_periode, 'no_urut' => 2],
            [
                'nama_kandidat' => 'Ian Kurniawan',
                'visi' => 'Membangun desa yang maju, amanah, dan berdaya saing.',
                'misi' => "Penguatan infrastruktur lingkungan warga\nProgram kesehatan dan pendidikan merata\nKolaborasi pemuda untuk inovasi desa",
            ]
        );

        Pemilih::firstOrCreate(
            ['nik' => '3201010101010001'],
            [
                'id_periode' => $periode->id_periode,
                'nama_lengkap' => 'Andi Saputra',
                'alamat' => 'Jl. Merdeka No. 10',
                'rt_rw' => '001/002',
                'status_pilih' => 'belum',
            ]
        );

        Pemilih::firstOrCreate(
            ['nik' => '3201010101010002'],
            [
                'id_periode' => $periode->id_periode,
                'nama_lengkap' => 'Citra Lestari',
                'alamat' => 'Jl. Melati No. 8',
                'rt_rw' => '003/004',
                'status_pilih' => 'belum',
            ]
        );
    }
}
