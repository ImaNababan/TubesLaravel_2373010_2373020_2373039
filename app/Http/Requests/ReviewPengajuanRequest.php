<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewPengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('kaprodi') ?? false;
    }

    public function rules(): array
    {
        return [
            'aksi' => ['required', 'in:setujui,tolak'],
            'catatan_kaprodi' => ['nullable', 'string', 'max:255', 'required_if:aksi,tolak'],
        ];
    }
}
