<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'topik' => ['required', 'in:Kunjungan & Edukasi,Kemitraan CSR,Karbon Trading,Produk Olahan Mangrove,Lainnya'],
            'pesan' => ['required', 'string', 'max:5000'],
        ];
    }
}
