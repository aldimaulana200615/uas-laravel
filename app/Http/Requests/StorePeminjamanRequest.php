<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'catatan' => $this->catatan ? strip_tags((string) $this->catatan) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'anggota_id' => ['required', 'exists:anggota,id'],
            'buku_ids' => ['required', 'array', 'min:1', 'max:3'],
            'buku_ids.*' => ['required', 'distinct', 'exists:buku,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'lama_pinjam' => ['required', 'integer', 'min:1', 'max:14'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'buku_ids.required' => 'Pilih minimal 1 buku yang akan dipinjam.',
            'buku_ids.max' => 'Maksimal hanya 3 judul buku per transaksi peminjaman.',
            'buku_ids.*.distinct' => 'Buku yang sama tidak boleh dipilih dua kali.',
        ];
    }
}