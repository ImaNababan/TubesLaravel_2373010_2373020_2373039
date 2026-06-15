<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NilaiMahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $nim = '2373030';

        $nilai = [
            // Semester 1
            ['kode_mk' => 'SI101', 'nama_mk' => 'Pengantar Sistem Informasi', 'huruf_mutu' => 'A', 'angka_mutu' => 4.00, 'mutu' => 12.00, 'sks' => 3, 'semester' => 1],
            ['kode_mk' => 'SI102', 'nama_mk' => 'Matematika Diskrit', 'huruf_mutu' => 'B+', 'angka_mutu' => 3.50, 'mutu' => 10.50, 'sks' => 3, 'semester' => 1],
            // dst...
            ['kode_mk' => 'SI103', 'nama_mk' => 'Algoritma dan Pemrograman', 'huruf_mutu' => 'A', 'angka_mutu' => 4.00, 'mutu' => 16.00, 'sks' => 4, 'semester' => 1],
            ['kode_mk' => 'SI104', 'nama_mk' => 'Bahasa Indonesia', 'huruf_mutu' => 'A', 'angka_mutu' => 4.00, 'mutu' => 8.00, 'sks' => 2, 'semester' => 1],

            // Semester 2
            ['kode_mk' => 'SI201', 'nama_mk' => 'Basis Data', 'huruf_mutu' => 'A', 'angka_mutu' => 4.00, 'mutu' => 16.00, 'sks' => 4, 'semester' => 2],
            ['kode_mk' => 'SI202', 'nama_mk' => 'Pemrograman Web', 'huruf_mutu' => 'B+', 'angka_mutu' => 3.50, 'mutu' => 10.50, 'sks' => 3, 'semester' => 2],
            ['kode_mk' => 'SI203', 'nama_mk' => 'Statistika', 'huruf_mutu' => 'B', 'angka_mutu' => 3.00, 'mutu' => 9.00, 'sks' => 3, 'semester' => 2],
            ['kode_mk' => 'SI204', 'nama_mk' => 'Kewarganegaraan', 'huruf_mutu' => 'A', 'angka_mutu' => 4.00, 'mutu' => 8.00, 'sks' => 2, 'semester' => 2],

            // Semester 3
            ['kode_mk' => 'SI301', 'nama_mk' => 'Analisis Proses Bisnis', 'huruf_mutu' => 'A', 'angka_mutu' => 4.00, 'mutu' => 12.00, 'sks' => 3, 'semester' => 3],
            ['kode_mk' => 'SI302', 'nama_mk' => 'Pemrograman Berorientasi Objek', 'huruf_mutu' => 'B+', 'angka_mutu' => 3.50, 'mutu' => 14.00, 'sks' => 4, 'semester' => 3],
            ['kode_mk' => 'SI303', 'nama_mk' => 'Jaringan Komputer', 'huruf_mutu' => 'B', 'angka_mutu' => 3.00, 'mutu' => 9.00, 'sks' => 3, 'semester' => 3],

            ['kode_mk' => 'SI401', 'nama_mk' => 'Rekayasa Perangkat Lunak', 'huruf_mutu' => 'A', 'angka_mutu' => 4.00, 'mutu' => 12.00, 'sks' => 3, 'semester' => 4],
            ['kode_mk' => 'SI402', 'nama_mk' => 'Sistem Informasi Akuntansi', 'huruf_mutu' => 'A', 'angka_mutu' => 4.00, 'mutu' => 12.00, 'sks' => 3, 'semester' => 4],
            ['kode_mk' => 'SI403', 'nama_mk' => 'Manajemen Proyek SI', 'huruf_mutu' => 'B+', 'angka_mutu' => 3.50, 'mutu' => 10.50, 'sks' => 3, 'semester' => 4],

            // Semester 5
            ['kode_mk' => 'SI501', 'nama_mk' => 'Keamanan Sistem Informasi', 'huruf_mutu' => 'A', 'angka_mutu' => 4.00, 'mutu' => 12.00, 'sks' => 3, 'semester' => 5],
            ['kode_mk' => 'SI502', 'nama_mk' => 'Kecerdasan Buatan', 'huruf_mutu' => 'B+', 'angka_mutu' => 3.50, 'mutu' => 10.50, 'sks' => 3, 'semester' => 5],
            ['kode_mk' => 'SI503', 'nama_mk' => 'Kerja Praktek', 'huruf_mutu' => 'A', 'angka_mutu' => 4.00, 'mutu' => 16.00, 'sks' => 4, 'semester' => 5],

            // Semester 6
            ['kode_mk' => 'SI601', 'nama_mk' => 'Skripsi', 'huruf_mutu' => 'A', 'angka_mutu' => 4.00, 'mutu' => 24.00, 'sks' => 6, 'semester' => 6],
            ['kode_mk' => 'SI602', 'nama_mk' => 'Etika Profesi', 'huruf_mutu' => 'A', 'angka_mutu' => 4.00, 'mutu' => 8.00, 'sks' => 2, 'semester' => 6],


        ];

        foreach ($nilai as $n) {
            DB::table('nilai_mahasiswa')->insert([
                'nomor_induk' => $nim,
                'kode_mk' => $n['kode_mk'],
                'nama_mk' => $n['nama_mk'],
                'huruf_mutu' => $n['huruf_mutu'],
                'angka_mutu' => $n['angka_mutu'],
                'mutu' => $n['mutu'],
                'sks' => $n['sks'],
                'semester' => $n['semester'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}