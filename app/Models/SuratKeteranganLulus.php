<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratKeteranganLulus extends Model
{
    use HasFactory;

    protected $table = 'surat_keterangan_lulus';
    protected $fillable = ['pengajuan_id', 'tanggal_lulus', 'gelar'];
    protected $casts = ['tanggal_lulus' => 'date'];

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(Pengajuan::class);
    }
}
