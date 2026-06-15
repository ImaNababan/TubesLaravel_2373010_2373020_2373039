<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect([
            ['kode_surat' => 'SKA', 'nama_surat' => 'Surat Keterangan Mahasiswa Aktif', 'deskripsi' => 'Surat keterangan bahwa mahasiswa aktif berkuliah.'],
            ['kode_surat' => 'SKL', 'nama_surat' => 'Surat Keterangan Lulus', 'deskripsi' => 'Surat keterangan kelulusan mahasiswa.'],
            ['kode_surat' => 'SPM', 'nama_surat' => 'Surat Pengantar Tugas Mata Kuliah', 'deskripsi' => 'Surat pengantar untuk kebutuhan tugas mata kuliah.'],
        ])->each(fn ($jenis) => JenisSurat::updateOrCreate(['kode_surat' => $jenis['kode_surat']], $jenis));
    }
}
