<?php

namespace Database\Factories;

use App\Models\Fasilitas;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LaporanFactory extends Factory
{
    protected $model = Laporan::class;

    public function definition(): array
    {
        return [
            'fasilitas_id' => Fasilitas::factory(),
            'user_id'      => User::factory(),
            'deskripsi'    => fake()->sentence(8),
            'urgensi'      => 'sedang',
            'status'       => 'dilaporkan',
        ];
    }
}
