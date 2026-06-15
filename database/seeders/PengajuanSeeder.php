<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\Pengajuan;
use App\Models\SuratKeteranganAktif;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengajuanSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa = User::where('email', 'mahasiswa.if@example.com')->first();
        $jenis = JenisSurat::where('kode_surat', 'SKA')->first();

        if (! $mahasiswa || ! $jenis) {
            return;
        }

        $pengajuan = Pengajuan::updateOrCreate(
            ['nomor_induk' => $mahasiswa->nomor_induk, 'jenis_surat_id' => $jenis->id, 'status_pengajuan' => 'menunggu'],
            [
                'kode_prodi' => $mahasiswa->kode_prodi,
                'tanggal_pengajuan' => now()->subDay(),
            ]
        );

        SuratKeteranganAktif::updateOrCreate(
            ['pengajuan_id' => $pengajuan->id],
            [
                'keperluan' => 'Pengajuan beasiswa',
                'semester' => 'Genap',
                'tahun_akademik_awal' => 2025,
                'tahun_akademik_akhir' => 2026,
            ]
        );
    }
}
