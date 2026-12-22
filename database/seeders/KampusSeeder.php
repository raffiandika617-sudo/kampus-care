<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\Gedung;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KampusSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Mahasiswa Demo', 'email' => 'mhs@kampus.test',
            'password' => Hash::make('password'), 'role' => 'mahasiswa',
        ]);
        User::create([
            'name' => 'Pengelola Demo', 'email' => 'admin@kampus.test',
            'password' => Hash::make('password'), 'role' => 'pengelola',
        ]);

        // Gedung E: lantai 1 (101-104), lantai 2 (201-204), lantai 3 (301-306)
        $gedungE = Gedung::create(['nama' => 'Gedung E', 'jumlah_lantai' => 3]);
        $this->buatRuangan($gedungE->id, 1, 4);
        $this->buatRuangan($gedungE->id, 2, 4);
        $this->buatRuangan($gedungE->id, 3, 6);

        // Gedung Fakultas: hanya lantai 4 (401-406)
        $gedungFakultas = Gedung::create(['nama' => 'Gedung Fakultas', 'jumlah_lantai' => 4]);
        $this->buatRuangan($gedungFakultas->id, 4, 6);
    }

    /**
     * Membuat ruangan pada satu lantai, misalnya lantai 1 dengan 4 ruangan menjadi Ruang 101-104.
     */
    private function buatRuangan(int $gedungId, int $lantai, int $jumlahRuangan): void
    {
        for ($i = 1; $i <= $jumlahRuangan; $i++) {
            $nomor = $lantai * 100 + $i;

            Fasilitas::create([
                'gedung_id' => $gedungId,
                'lantai'    => $lantai,
                'nama'      => "Ruang {$nomor}",
                'kategori'  => 'Lainnya',
            ]);
        }
    }
}