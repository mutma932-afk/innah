<?php

namespace App\Http\Requests;

use App\Models\LaporanMasalah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLaporanMasalahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis' => ['required', Rule::in(array_keys(LaporanMasalah::DAFTAR_JENIS))],
            'deskripsi' => ['required', 'string', 'min:10', 'max:1500'],
        ];
    }

    public function messages(): array
    {
        return [
            'deskripsi.min' => 'Mohon jelaskan masalah minimal 10 karakter agar mudah ditindaklanjuti admin.',
        ];
    }
}
