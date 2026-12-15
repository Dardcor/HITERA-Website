<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Membuat riwayat notifikasi in-app (hitera_notifikasi_history di versi Next.js)
 * dan, bila dikonfigurasi, mengirim webhook Discord server-side.
 *
 * Catatan keamanan: versi Next.js mengirim password plaintext ke Discord saat
 * login/register. Itu TIDAK direplikasi. Webhook di sini hanya berisi ringkasan
 * aktivitas non-sensitif dan URL-nya tidak terekspos ke browser.
 */
class HiteraNotifier
{
    /**
     * @param  'keuangan'|'kesehatan'|'tugas'|'deadline'  $tipe
     */
    public function notify(User $user, string $tipe, string $pesan): ?Notifikasi
    {
        $settings = $user->hiteraSettings();
        $field = match ($tipe) {
            'keuangan' => 'keuangan_notif_enabled',
            'kesehatan' => 'kesehatan_notif_enabled',
            default => 'tugas_notif_enabled',
        };

        if (! $settings->notifikasi_enabled && ! $settings->{$field}) {
            return null;
        }

        return $user->notifikasi()->create([
            'tipe' => $tipe,
            'pesan' => $pesan,
            'is_read' => false,
        ]);
    }

    /** Webhook Discord opsional; kegagalan tidak boleh menggagalkan request utama. */
    public function discord(string $channel, string $content): void
    {
        $url = config("services.discord.{$channel}");
        if (! $url) {
            return;
        }

        try {
            Http::timeout(5)->post($url, ['content' => $content]);
        } catch (\Throwable $e) {
            Log::warning('Discord webhook HITERA gagal', ['channel' => $channel, 'error' => $e->getMessage()]);
        }
    }
}
