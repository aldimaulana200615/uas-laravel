<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'kode_buku' => strip_tags((string) $this->kode_buku),
            'judul' => strip_tags((string) $this->judul),
            'penulis' => strip_tags((string) $this->penulis),
            'deskripsi' => $this->deskripsi ? strip_tags((string) $this->deskripsi) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'kode_buku' => ['required', 'string', 'max:50', 'unique:buku,kode_buku'],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'penerbit_id' => ['required', 'exists:penerbit,id'],
            'tahun_terbit' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'sampul' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
}