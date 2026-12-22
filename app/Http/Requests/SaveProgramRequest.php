<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
            'nama' => ['required', 'string', 'max:150'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'status' => ['required', 'boolean'],
            'gambar_utama' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'deleted_contents' => ['nullable', 'string'],
            'contents' => ['nullable', 'array'],
            'contents.*.id' => ['nullable', 'integer'],
            'contents.*.judul' => ['required_with:contents', 'string', 'max:200'],
            'contents.*.kategori' => ['nullable', 'string', 'in:flora,fauna,umum'],
            'contents.*.nama_ilmiah' => ['nullable', 'string', 'max:150'],
            'contents.*.deskripsi' => ['required_with:contents', 'string'],
            'contents.*.gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }
}
