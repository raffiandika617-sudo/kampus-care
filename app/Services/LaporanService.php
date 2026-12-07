<?php

namespace App\Services;

use App\Models\Laporan;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class LaporanService
{
    public const STATUS = ['dilaporkan', 'diproses', 'selesai'];

    public function buat(array $data, int $userId, ?UploadedFile $foto = null): Laporan
    {
        $fotoPath = $foto ? $foto->store('laporan', 'public') : null;

        return Laporan::create([
            'fasilitas_id' => $data['fasilitas_id'],
            'user_id'      => $userId,
            'deskripsi'    => $data['deskripsi'],
            'urgensi'      => $data['urgensi'] ?? 'sedang',
            'status'       => 'dilaporkan',
            'foto'         => $fotoPath,
        ]);
    }

    public function ubahStatus(Laporan $laporan, string $statusBaru): Laporan
    {
        if (! in_array($statusBaru, self::STATUS, true)) {
            throw ValidationException::withMessages([
                'status' => 'Status tidak valid.',
            ]);
        }

        $laporan->update(['status' => $statusBaru]);

        return $laporan->fresh();
    }

    public function filter(array $filter)
    {
        return Laporan::query()
            ->with(['fasilitas.gedung', 'user:id,name'])
            ->when($filter['gedung_id'] ?? null, fn ($q, $id) =>
                $q->whereHas('fasilitas', fn ($f) => $f->where('gedung_id', $id)))
            ->when($filter['kategori'] ?? null, fn ($q, $k) =>
                $q->whereHas('fasilitas', fn ($f) => $f->where('kategori', $k)))
            ->when($filter['status'] ?? null, fn ($q, $s) =>
                $q->where('status', $s))
            ->latest()
            ->paginate(10);
    }

    public function dashboard(): array
    {
        return [
            'per_status' => Laporan::selectRaw('status, COUNT(*) as total')
                ->groupBy('status')->pluck('total', 'status'),
            'per_gedung' => Laporan::join('fasilitas', 'fasilitas.id', '=', 'laporans.fasilitas_id')
                ->join('gedungs', 'gedungs.id', '=', 'fasilitas.gedung_id')
                ->selectRaw('gedungs.nama, COUNT(*) as total')
                ->groupBy('gedungs.nama')->pluck('total', 'nama'),
        ];
    }
}
