<?php

namespace Tests\Feature;

use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeuanganTest extends TestCase
{
    use RefreshDatabase;

    public function test_tambah_dan_hapus_transaksi(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/dashboard/keuangan', [
            'jenis' => 'pengeluaran',
            'jumlah' => 25000,
            'kategori' => 'Makanan',
            'deskripsi' => 'Makan siang',
            'tanggal' => '2026-12-15',
        ])->assertRedirect();

        $this->assertDatabaseHas('transaksi', [
            'user_id' => $user->id,
            'kategori' => 'Makanan',
            'jumlah' => 25000,
        ]);

        $transaksi = Transaksi::first();
        $this->actingAs($user)
            ->delete("/dashboard/keuangan/{$transaksi->id}")
            ->assertRedirect();
        $this->assertDatabaseMissing('transaksi', ['id' => $transaksi->id]);
    }

    public function test_kategori_harus_sesuai_jenis(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/dashboard/keuangan', [
            'jenis' => 'pemasukan',
            'jumlah' => 1000,
            'kategori' => 'Makanan',
            'tanggal' => '2026-12-15',
        ])->assertSessionHasErrors('kategori');
    }

    public function test_tidak_bisa_menghapus_transaksi_user_lain(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $transaksi = Transaksi::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
            ->delete("/dashboard/keuangan/{$transaksi->id}")
            ->assertForbidden();
        $this->assertDatabaseHas('transaksi', ['id' => $transaksi->id]);
    }

    public function test_halaman_keuangan_dan_history_tampil(): void
    {
        $user = User::factory()->create();
        Transaksi::factory()->create([
            'user_id' => $user->id,
            'jenis' => 'pemasukan',
            'kategori' => 'Gaji',
            'jumlah' => 5000000,
            'tanggal' => now('Asia/Jakarta')->format('Y-m-d'),
        ]);

        $this->actingAs($user)->get('/dashboard/keuangan')
            ->assertOk()
            ->assertSee('Rp 5.000.000');
        $this->actingAs($user)->get('/dashboard/keuangan/history?preset=Semua')
            ->assertOk()
            ->assertSee('Gaji');
    }
}
