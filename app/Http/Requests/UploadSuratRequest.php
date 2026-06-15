<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadSuratRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(['manajer_operasional', 'tata_usaha']) ?? false;
    }

    public function rules(): array
    {
        return [
            'file_surat' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'catatan_tu' => ['nullable', 'string', 'max:255'],
        ];
    }
}
