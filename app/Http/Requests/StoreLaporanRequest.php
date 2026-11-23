<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dijaga middleware auth + role
    }

    public function rules(): array
    {
        return [
            'judul'       => ['required', 'string', 'max:200'],
            'isi_laporan' => ['required', 'string', 'max:2000'],
            'id_kategori' => ['nullable', 'integer', 'exists:kategori,id_kategori'],
            'foto'        => ['nullable', 'array', 'max:5'],
            'foto.*'      => ['image', 'mimes:jpg,jpeg,png,gif', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required'       => 'Judul laporan wajib diisi.',
            'isi_laporan.required' => 'Isi laporan wajib diisi.',
            'foto.max'             => 'Maksimal 5 foto per laporan.',
            'foto.*.image'         => 'File harus berupa gambar.',
            'foto.*.mimes'         => 'Format foto harus JPG, PNG, atau GIF.',
            'foto.*.max'           => 'Ukuran tiap foto maksimal 5MB.',
        ];
    }
}