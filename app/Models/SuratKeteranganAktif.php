<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratKeteranganAktif extends Model
{
    use HasFactory;

    protected $table = 'surat_keterangan_aktif';
    protected $fillable = ['pengajuan_id', 'keperluan', 'semester', 'tahun_akademik_awal', 'tahun_akademik_akhir'];

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(Pengajuan::class);
    }
}
