<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LaporanResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'        => $this->id,
            'deskripsi' => $this->deskripsi,
            'urgensi'   => $this->urgensi,
            'status'    => $this->status,
            'foto'      => $this->foto ? asset('storage/' . $this->foto) : null,
            'tanggal'   => $this->created_at->translatedFormat('d M Y H:i'),
            'fasilitas' => [
                'nama'     => $this->fasilitas->nama,
                'kategori' => $this->fasilitas->kategori,
                'lantai'   => $this->fasilitas->lantai,
                'gedung'   => $this->fasilitas->gedung->nama,
            ],
            'pelapor'   => $this->user->name,
        ];
    }
}
