<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MitraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_instansi' => ['required', 'string', 'max:150'],
            'jenis_kontribusi' => ['required', 'string', 'max:150'],
            'jumlah' => ['required', 'string', 'max:150'],
            'tahun' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'in:AKTIF,SELESAI'],
        ];
    }
}
