<?php

namespace Database\Factories;

use App\Models\JenisSurat;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengajuan>
 */
class PengajuanFactory extends Factory
{
    protected $model = Pengajuan::class;

    public function definition(): array
    {
        $mahasiswa = User::whereHas('role', fn ($query) => $query->where('name', 'mahasiswa'))->inRandomOrder()->first();

        return [
            'nomor_induk' => $mahasiswa?->nomor_induk,
            'jenis_surat_id' => JenisSurat::inRandomOrder()->value('id'),
            'kode_prodi' => $mahasiswa?->kode_prodi,
            'status_pengajuan' => fake()->randomElement(['menunggu', 'disetujui', 'ditolak', 'selesai']),
            'tanggal_pengajuan' => fake()->dateTimeBetween('-2 months', 'now'),
        ];
    }
}
