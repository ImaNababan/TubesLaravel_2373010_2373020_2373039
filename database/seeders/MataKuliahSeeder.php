<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        collect([
            ['kode_mk' => 'IF301', 'nama_mk' => 'Pemrograman Aplikasi Bisnis', 'kode_prodi' => 'IF', 'sks' => 3, 'semester' => 6],
            ['kode_mk' => 'IF302', 'nama_mk' => 'Rekayasa Perangkat Lunak', 'kode_prodi' => 'IF', 'sks' => 3, 'semester' => 5],
            ['kode_mk' => 'SI301', 'nama_mk' => 'Analisis Proses Bisnis', 'kode_prodi' => 'SI', 'sks' => 3, 'semester' => 5],
            ['kode_mk' => 'SI302', 'nama_mk' => 'Manajemen Proyek Sistem Informasi', 'kode_prodi' => 'SI', 'sks' => 3, 'semester' => 6],
        ])->each(fn ($mk) => MataKuliah::updateOrCreate(['kode_mk' => $mk['kode_mk']], $mk));
    }
}
