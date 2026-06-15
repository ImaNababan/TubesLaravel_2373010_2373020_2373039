<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SuratPengantarMatkul extends Model
{
    use HasFactory;

    protected $table = 'surat_pengantar_matkul';
    protected $fillable = [
        'pengajuan_id',
        'kode_mk',
        'tujuan_perusahaan',
        'alamat_perusahaan',
        'nama_pic_perusahaan',
        'jabatan_pic',
        'divisi_perusahaan',
        'keperluan',
    ];

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'kode_mk', 'kode_mk');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(AnggotaSpm::class, 'spm_id');
    }
}
