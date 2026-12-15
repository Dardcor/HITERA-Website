<?php

namespace Tests\Feature;

use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PengaturanNotifikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_halaman_pengaturan_tampil(): void
    {
        $user = User::factory()->create();

        foreach ([
            '/dashboard',
            '/dashboard/notifikasi',
            '/dashboard/pengaturan',
            '/dashboard/pengaturan/profil',
            '/dashboard/pengaturan/bahasa',
            '/dashboard/pengaturan/lokasi',
            '/dashboard/pengaturan/notifikasi',
            '/dashboard/pengaturan/kontrol-data',
        ] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }
    }

    public function test_update_profil_bahasa_tema_dan_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('lama12345')]);

        $this->actingAs($user)->put('/dashboard/pengaturan/profil', [
            'username' => 'dardcor',
            'full_name' => 'Dardcor Hitera',
        ])->assertRedirect();
        $this->assertSame('Dardcor Hitera', $user->fresh()->name);
        $this->assertSame('dardcor', $user->fresh()->username);

        $this->actingAs($user)->put('/dashboard/pengaturan/bahasa', ['bahasa' => 'en'])->assertRedirect();
        $this->assertSame('en', $user->hiteraSettings()->fresh()->bahasa);

        $this->actingAs($user)->post('/dashboard/pengaturan/tema', ['tema' => 'light'])->assertRedirect();
        $this->assertSame('light', $user->hiteraSettings()->fresh()->tema);

        $this->actingAs($user)->put('/dashboard/pengaturan/profil/password', [
            'password' => 'baru12345',
            'password_confirmation' => 'baru12345',
        ])->assertRedirect();
        $this->assertTrue(Hash::check('baru12345', $user->fresh()->password));
    }

    public function test_notifikasi_dibuat_bila_aktif_dan_ditandai_terbaca(): void
    {
        $user = User::factory()->create();
        $user->hiteraSettings()->update(['keuangan_notif_enabled' => true]);

        $this->actingAs($user)->post('/dashboard/keuangan', [
            'jenis' => 'pemasukan',
            'jumlah' => 100000,
            'kategori' => 'Gaji',
            'tanggal' => '2026-12-15',
        ])->assertRedirect();

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $user->id,
            'tipe' => 'keuangan',
            'is_read' => false,
        ]);

        $this->actingAs($user)->get('/dashboard/notifikasi')->assertOk();
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $user->id,
            'is_read' => true,
        ]);
    }

    public function test_import_dan_export_json_localstorage(): void
    {
        $user = User::factory()->create();

        $json = json_encode([
            'hitera_transaksi' => [[
                'user_id' => 'user-lain-diabaikan',
                'jenis' => 'pengeluaran',
                'jumlah' => 15000,
                'kategori' => 'Transport',
                'deskripsi' => 'Bensin',
                'tanggal' => '2026-12-14',
                'created_at' => '2026-12-14T10:00:00Z',
            ]],
            'hitera_kesehatan' => [[
                'tanggal' => '2026-12-14',
                'air_minum' => 7,
                'jam_tidur' => 8,
                'olahraga_jam' => 0,
                'olahraga_menit' => 30,
                'catatan' => 'OK',
            ]],
            'hitera_tugas' => [[
                'judul' => 'Tugas lama',
                'prioritas' => 'sedang',
                'status' => 'aktif',
                'tanggal_target' => '2026-12-14',
            ]],
        ]);

        $this->actingAs($user)
            ->post('/dashboard/pengaturan/kontrol-data/import', ['json' => $json])
            ->assertRedirect();

        $this->assertDatabaseHas('transaksi', ['user_id' => $user->id, 'kategori' => 'Transport']);
        $this->assertDatabaseHas('data_kesehatan', ['user_id' => $user->id, 'air_minum' => 7]);
        $this->assertDatabaseHas('tugas', ['user_id' => $user->id, 'judul' => 'Tugas lama']);

        // Import ulang tidak menggandakan data.
        $this->actingAs($user)
            ->post('/dashboard/pengaturan/kontrol-data/import', ['json' => $json])
            ->assertRedirect();
        $this->assertDatabaseCount('transaksi', 1);
        $this->assertDatabaseCount('tugas', 1);

        $export = $this->actingAs($user)
            ->get('/dashboard/pengaturan/kontrol-data/export')
            ->assertOk();
        $this->assertStringContainsString('hitera_transaksi', $export->streamedContent());
    }

    public function test_hapus_semua_data(): void
    {
        $user = User::factory()->create();
        Transaksi::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->delete('/dashboard/pengaturan/kontrol-data')
            ->assertRedirect();

        $this->assertDatabaseCount('transaksi', 0);
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }
}
