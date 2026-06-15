<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramStudi extends Model
{
    use HasFactory;

    protected $table = 'program_studi';
    protected $primaryKey = 'kode_prodi';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['kode_prodi', 'nama_prodi', 'jenjang'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'kode_prodi', 'kode_prodi');
    }

    public function pengajuan(): HasMany
    {
        return $this->hasMany(Pengajuan::class, 'kode_prodi', 'kode_prodi');
    }
}
