<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTawaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_penjual' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', 'string', 'max:150'],
            'nama_makanan' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'harga_asli' => ['required', 'numeric', 'min:500', 'max:9999999'],
            'harga_surplus' => ['required', 'numeric', 'min:0', 'lte:harga_asli'],
            'jumlah_porsi' => ['required', 'integer', 'min:1', 'max:500'],
            'batas_waktu' => ['required', 'date'],
            'estimasi_jarak_m' => ['nullable', 'integer', 'min:1', 'max:20000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'harga_surplus.lte' => 'Harga surplus tidak boleh lebih tinggi dari harga asli.',
        ];
    }
}
