<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnggotaSpm extends Model
{
    protected $table = 'anggota_spm';
    public $timestamps = false;
    protected $fillable = ['spm_id', 'nomor_induk'];

    public function suratPengantarMatkul(): BelongsTo
    {
        return $this->belongsTo(SuratPengantarMatkul::class, 'spm_id');
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nomor_induk', 'nomor_induk');
    }
}
