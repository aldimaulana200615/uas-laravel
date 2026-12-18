<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BukuResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_buku' => $this->kode_buku,
            'judul' => $this->judul,
            'penulis' => $this->penulis,
            'tahun_terbit' => $this->tahun_terbit,
            'stok' => $this->stok,
            'deskripsi' => $this->deskripsi,
            'sampul_url' => $this->sampul ? asset('storage/' . $this->sampul) : null,
            'kategori' => [
                'id' => $this->kategori?->id,
                'nama_kategori' => $this->kategori?->nama_kategori,
            ],
            'penerbit' => [
                'id' => $this->penerbit?->id,
                'nama_penerbit' => $this->penerbit?->nama_penerbit,
            ],
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}