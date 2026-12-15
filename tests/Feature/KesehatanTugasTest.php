<?php

namespace Tests\Feature;

use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KesehatanTugasTest extends TestCase
{
    use RefreshDatabase;

    public function test_simpan_kesehatan_upsert_per_hari(): void
    {
        $user = User::factory()->create();

        $payload = [
            'tanggal' => '2026-12-15',
            'air_minum' => 6,
            'jam_tidur' => 7.5,
            'olahraga_jam' => 1,
            'olahraga_menit' => 30,
            'catatan' => 'Segar',
        ];
        $this->actingAs($user)->post('/dashboard/kesehatan', $payload)->assertRedirect();
        $this->actingAs($user)->post('/dashboard/kesehatan', [...$payload, 'air_minum' => 8])->assertRedirect();

        $this->assertDatabaseCount('data_kesehatan', 1);
        $this->assertDatabaseHas('data_kesehatan', [
            'user_id' => $user->id,
            'air_minum' => 8,
        ]);

        $this->actingAs($user)->get('/dashboard/kesehatan?tanggal=2026-12-15')
            ->assertOk()
            ->assertSee('Segar');
        $this->actingAs($user)->get('/dashboard/kesehatan/history?preset=Semua')
            ->assertOk();
    }

    public function test_tambah_toggle_dan_hapus_tugas(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/dashboard/tugas', [
            'judul' => 'Belajar Laravel',
            'deskripsi' => 'Konversi HITERA',
            'prioritas' => 'tinggi',
            'deadline' => '2026-12-20',
            'waktu_deadline' => '09:00',
        ])->assertRedirect();

        $tugas = Tugas::first();
        $this->assertSame('aktif', $tugas->status);
        $this->assertSame(now('Asia/Jakarta')->format('Y-m-d'), $tugas->tanggal_target->format('Y-m-d'));

        $this->actingAs($user)->patch("/dashboard/tugas/{$tugas->id}/toggle")->assertRedirect();
        $this->assertSame('selesai', $tugas->fresh()->status);
        $this->assertNotNull($tugas->fresh()->tanggal_selesai);

        $this->actingAs($user)->patch("/dashboard/tugas/{$tugas->id}/toggle")->assertRedirect();
        $this->assertSame('aktif', $tugas->fresh()->status);
        $this->assertNull($tugas->fresh()->tanggal_selesai);

        $this->actingAs($user)->get('/dashboard/tugas?filter=aktif')
            ->assertOk()
            ->assertSee('Belajar Laravel');
        $this->actingAs($user)->get('/dashboard/tugas/history?preset=Semua')
            ->assertOk()
            ->assertSee('Belajar Laravel');

        $this->actingAs($user)->delete("/dashboard/tugas/{$tugas->id}")->assertRedirect();
        $this->assertDatabaseMissing('tugas', ['id' => $tugas->id]);
    }

    public function test_tidak_bisa_toggle_tugas_user_lain(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $tugas = Tugas::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
            ->patch("/dashboard/tugas/{$tugas->id}/toggle")
            ->assertForbidden();
    }
}
