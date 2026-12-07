<?php

namespace Tests\Feature;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_tidak_bisa_ubah_status(): void
    {
        $mhs = User::factory()->create(['role' => 'mahasiswa']);
        $laporan = Laporan::factory()->create();

        $this->actingAs($mhs, 'sanctum')
            ->patchJson("/api/laporan/{$laporan->id}/status", ['status' => 'selesai'])
            ->assertStatus(403);
    }

    public function test_pengelola_bisa_ubah_status(): void
    {
        $admin = User::factory()->create(['role' => 'pengelola']);
        $laporan = Laporan::factory()->create();

        $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/laporan/{$laporan->id}/status", ['status' => 'diproses'])
            ->assertOk()
            ->assertJsonPath('data.status', 'diproses');
    }
}
