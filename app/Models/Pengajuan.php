<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan';
    protected $fillable = [
        'nomor_induk',
        'jenis_surat_id',
        'kode_prodi',
        'status_pengajuan',
        'tanggal_pengajuan',
        'tanggal_persetujuan',
        'catatan_kaprodi',
        'catatan_tu',
        'file_surat',
        'tanggal_upload',
        'disetujui_oleh',
        'diupload_oleh',
    ];
    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
        'tanggal_persetujuan' => 'datetime',
        'tanggal_upload' => 'datetime',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nomor_induk', 'nomor_induk');
    }

    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class);
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'kode_prodi', 'kode_prodi');
    }

    public function ska(): HasOne
    {
        return $this->hasOne(SuratKeteranganAktif::class);
    }

    public function skl(): HasOne
    {
        return $this->hasOne(SuratKeteranganLulus::class);
    }

    public function spm(): HasOne
    {
        return $this->hasOne(SuratPengantarMatkul::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diupload_oleh');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function scopeForProdi(Builder $query, array $kodeProdi): Builder
    {
        return $query->whereIn('kode_prodi', $kodeProdi);
    }

    public function getStatusLabelAttribute(): string
    {
        return [
            'menunggu' => 'Menunggu Persetujuan',
            'disetujui' => 'Disetujui Kaprodi',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai',
        ][$this->status_pengajuan] ?? $this->status_pengajuan;
    }
}
