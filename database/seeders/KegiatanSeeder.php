<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kegiatan')->updateOrInsert([
            [
                'id_kategori' => 1,
                'judul' => 'Seminar Nasional AI for the Future',
                'deskripsi' => 'Seminar nasional yang membahas pemahaman kecerdasan buatan, optimalisasi produktivitas, dan menghadapi transformasi digital di era modern. Pemateri: Achmad Ramadhan, S.Pd.',
                'penyelenggara' => 'Eduuverse',
                'tanggal' => '2026-12-27',
                'batas_pendaftaran' => '2026-12-26',
                'lokasi' => 'Online (Zoom Meeting & Live YouTube)',
                'biaya' => 0,
                'link_pendaftaran' => 'https://bit.ly/Rsn218',
            ],
            [
                'id_kategori' => 2,
                'judul' => 'Internet of Things Competition - DERRICK 2027',
                'deskripsi' => 'Kompetisi IoT untuk mahasiswa dengan tema Intelligent Energy Era: AIoT Innovation for Smarter, Safer, and Greener Energy Operations. Hadiah juara 1 Rp3.000.000, juara 2 Rp2.500.000, dan juara 3 Rp1.250.000.',
                'penyelenggara' => 'DERRICK 2027',
                'tanggal' => '2027-04-03',
                'batas_pendaftaran' => '2026-12-24',
                'lokasi' => 'Belum diumumkan',
                'biaya' => 180000,
                'link_pendaftaran' => 'https://derrick2027.id',
            ],
            [
                'id_kategori' => 2,
                'judul' => 'TECHCOMFEST 2027 - UI/UX Design Competition',
                'deskripsi' => 'Kompetisi desain UI/UX untuk mahasiswa yang berfokus pada inovasi desain antarmuka dan pengalaman pengguna.',
                'penyelenggara' => 'UKM Polytechnic Computer Club (PCC), Politeknik Negeri Semarang',
                'tanggal' => '2027-01-27',
                'batas_pendaftaran' => '2026-12-17',
                'lokasi' => 'Politeknik Negeri Semarang',
                'biaya' => 85000,
                'link_pendaftaran' => 'https://techcomfest.ukmpcc.org/',
            ],
        ]);
    }
}