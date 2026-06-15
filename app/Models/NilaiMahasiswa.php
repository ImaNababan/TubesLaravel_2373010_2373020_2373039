<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiMahasiswa extends Model
{
    protected $table = 'nilai_mahasiswa';
    protected $fillable = ['nomor_induk', 'kode_mk', 'nama_mk', 'huruf_mutu', 'angka_mutu', 'mutu', 'sks', 'semester'];
}