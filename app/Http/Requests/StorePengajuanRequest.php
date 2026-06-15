<?php

namespace App\Http\Requests;

use App\Models\JenisSurat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StorePengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('mahasiswa') ?? false;
    }

    public function rules(): array
    {
        return [
            'jenis_surat_id' => ['required', 'exists:jenis_surat,id'],
            'keperluan' => ['nullable', 'string', 'max:255'],
            'semester' => ['nullable', 'string', 'max:20'],
            'tahun_akademik_awal' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'tahun_akademik_akhir' => ['nullable', 'integer', 'min:2000', 'max:2100', 'gte:tahun_akademik_awal'],
            'tanggal_lulus' => ['nullable', 'date', 'before_or_equal:today'],
            'gelar' => ['nullable', 'string', 'max:20'],
            'kode_mk' => ['nullable', 'exists:mata_kuliah,kode_mk'],
            'tujuan_perusahaan' => ['nullable', 'string', 'max:255'],
            'alamat_perusahaan' => ['nullable', 'string', 'max:255'],
            'nama_pic_perusahaan' => ['nullable', 'string', 'max:100'],
            'jabatan_pic' => ['nullable', 'string', 'max:100'],
            'divisi_perusahaan' => ['nullable', 'string', 'max:100'],
            'anggota_nomor_induk' => ['nullable', 'array'],
            'anggota_nomor_induk.*' => ['nullable', 'exists:users,nomor_induk'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $jenis = JenisSurat::find($this->input('jenis_surat_id'));

            if (!$jenis) {
                return;
            }

            $required = match ($jenis->kode_surat) {
                'SKA' => ['keperluan', 'semester', 'tahun_akademik_awal', 'tahun_akademik_akhir'],
                'SKL' => ['tanggal_lulus', 'gelar'],
                'SPM' => ['kode_mk', 'tujuan_perusahaan', 'alamat_perusahaan', 'keperluan'],
                default => [],
            };

            foreach ($required as $field) {
                if (blank($this->input($field))) {
                    $validator->errors()->add($field, 'Field ini wajib diisi untuk jenis surat ' . $jenis->kode_surat . '.');
                }
            }
        });
    }
}
