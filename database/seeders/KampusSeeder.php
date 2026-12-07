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

        $gedung = Gedung::create(['nama' => 'Gedung A', 'jumlah_lantai' => 3]);

        Fasilitas::create(['gedung_id' => $gedung->id, 'lantai' => 1, 'nama' => 'AC Ruang 101', 'kategori' => 'AC']);
        Fasilitas::create(['gedung_id' => $gedung->id, 'lantai' => 2, 'nama' => 'Toilet Pria Lt.2', 'kategori' => 'Toilet']);
        Fasilitas::create(['gedung_id' => $gedung->id, 'lantai' => 3, 'nama' => 'Lampu Koridor', 'kategori' => 'Listrik']);
    }
}