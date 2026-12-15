<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Export/import JSON untuk migrasi data localStorage versi Next.js.
 *
 * Format (kunci sama seperti localStorage lama):
 * {
 *   "hitera_transaksi": [{jenis, jumlah, kategori, deskripsi, tanggal, created_at}, ...],
 *   "hitera_kesehatan": [{tanggal, air_minum, jam_tidur, olahraga_jam, olahraga_menit, catatan, created_at}, ...],
 *   "hitera_tugas": [{judul, deskripsi, prioritas, status, tanggal_target, deadline, waktu_deadline, tanggal_selesai, created_at}, ...],
 *   "hitera_notifikasi_history": [{tipe, pesan, is_read, created_at}, ...],
 *   "settings": {bahasa, notifikasi_enabled, ...},
 *   "profile": {username, full_name}
 * }
 *
 * Keamanan: user_id di berkas selalu diabaikan (data masuk ke akun yang login),
 * password/akun lama tidak pernah diimpor, duplikat dilewati.
 */
class DataTransferController extends Controller
{
    public function export(Request $request): StreamedResponse
    {
        $user = $request->user();
        $settings = $user->hiteraSettings();

        $payload = [
            'hitera_transaksi' => $user->transaksi()->oldest()->get()
                ->map(fn ($t) => [
                    'jenis' => $t->jenis,
                    'jumlah' => (float) $t->jumlah,
                    'kategori' => $t->kategori,
                    'deskripsi' => $t->deskripsi,
                    'tanggal' => $t->tanggal->format('Y-m-d'),
                    'created_at' => $t->created_at->toIso8601String(),
                ])->all(),
            'hitera_kesehatan' => $user->dataKesehatan()->oldest()->get()
                ->map(fn ($k) => [
                    'tanggal' => $k->tanggal->format('Y-m-d'),
                    'air_minum' => $k->air_minum,
                    'jam_tidur' => $k->jam_tidur !== null ? (float) $k->jam_tidur : null,
                    'olahraga_jam' => $k->olahraga_jam,
                    'olahraga_menit' => $k->olahraga_menit,
                    'catatan' => $k->catatan,
                    'created_at' => $k->created_at->toIso8601String(),
                ])->all(),
            'hitera_tugas' => $user->tugas()->oldest()->get()
                ->map(fn ($t) => [
                    'judul' => $t->judul,
                    'deskripsi' => $t->deskripsi,
                    'prioritas' => $t->prioritas,
                    'status' => $t->status,
                    'tanggal_target' => $t->tanggal_target->format('Y-m-d'),
                    'deadline' => $t->deadline?->format('Y-m-d'),
                    'waktu_deadline' => $t->waktu_deadline ? substr((string) $t->waktu_deadline, 0, 5) : null,
                    'tanggal_selesai' => $t->tanggal_selesai?->toIso8601String(),
                    'created_at' => $t->created_at->toIso8601String(),
                ])->all(),
            'hitera_notifikasi_history' => $user->notifikasi()->oldest()->get()
                ->map(fn ($n) => [
                    'tipe' => $n->tipe,
                    'pesan' => $n->pesan,
                    'is_read' => (bool) $n->is_read,
                    'created_at' => $n->created_at->toIso8601String(),
                ])->all(),
            'settings' => [
                'bahasa' => $settings->bahasa,
                'tema' => $settings->tema,
                'notifikasi_enabled' => (bool) $settings->notifikasi_enabled,
                'keuangan_notif_enabled' => (bool) $settings->keuangan_notif_enabled,
                'kesehatan_notif_enabled' => (bool) $settings->kesehatan_notif_enabled,
                'tugas_notif_enabled' => (bool) $settings->tugas_notif_enabled,
                'keuangan_notif_time' => $settings->keuangan_notif_time,
                'kesehatan_notif_time' => $settings->kesehatan_notif_time,
                'tugas_notif_time' => $settings->tugas_notif_time,
                'lokasi_enabled' => (bool) $settings->lokasi_enabled,
            ],
            'profile' => [
                'username' => $user->username,
                'full_name' => $user->name,
            ],
        ];

        return response()->streamDownload(function () use ($payload) {
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, 'hitera-export.json', ['Content-Type' => 'application/json']);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['nullable', 'file', 'max:5120'],
            'json' => ['nullable', 'string', 'max:5242880'],
        ]);

        $raw = $request->hasFile('file')
            ? file_get_contents($request->file('file')->getRealPath())
            : (string) $request->input('json', '');

        $data = json_decode($raw, true);
        if (! is_array($data)) {
            return back()->with('toast_error', 'Format JSON tidak valid.');
        }

        $user = $request->user();
        $counts = ['transaksi' => 0, 'kesehatan' => 0, 'tugas' => 0, 'notifikasi' => 0];

        DB::transaction(function () use ($data, $user, &$counts) {
            // Transaksi: kunci lama hitera_transaksi, plus kunci yatim history.
            $transaksiRows = array_merge(
                $this->rows($data, 'hitera_transaksi'),
                $this->rows($data, 'hitera_keuangan_transaksi'),
            );
            foreach ($transaksiRows as $row) {
                if (! in_array($row['jenis'] ?? null, ['pemasukan', 'pengeluaran'], true)) {
                    continue;
                }
                $kategoriValid = array_merge(Transaksi::KATEGORI_PEMASUKAN, Transaksi::KATEGORI_PENGELUARAN);
                $attrs = [
                    'jenis' => $row['jenis'],
                    'jumlah' => is_numeric($row['jumlah'] ?? null) ? (float) $row['jumlah'] : 0,
                    'kategori' => in_array($row['kategori'] ?? null, $kategoriValid, true) ? $row['kategori'] : 'Lainnya',
                    'deskripsi' => isset($row['deskripsi']) ? (string) $row['deskripsi'] : null,
                    'tanggal' => $this->dateOrToday($row['tanggal'] ?? null),
                ];
                if ($attrs['jumlah'] <= 0) {
                    continue;
                }
                $exists = $user->transaksi()
                    ->where('jenis', $attrs['jenis'])
                    ->where('jumlah', $attrs['jumlah'])
                    ->where('kategori', $attrs['kategori'])
                    ->whereDate('tanggal', $attrs['tanggal'])
                    ->when($attrs['deskripsi'] !== null, fn ($q) => $q->where('deskripsi', $attrs['deskripsi']))
                    ->exists();
                if (! $exists) {
                    $user->transaksi()->create($attrs);
                    $counts['transaksi']++;
                }
            }

            foreach ($this->rows($data, 'hitera_kesehatan') as $row) {
                $tanggal = $this->dateOrToday($row['tanggal'] ?? null);
                if ($user->dataKesehatan()->whereDate('tanggal', $tanggal)->exists()) {
                    continue;
                }
                $user->dataKesehatan()->create([
                    'tanggal' => $tanggal,
                    'air_minum' => max(0, (int) ($row['air_minum'] ?? 0)),
                    'jam_tidur' => is_numeric($row['jam_tidur'] ?? null) ? (float) $row['jam_tidur'] : 0,
                    'olahraga_jam' => max(0, min(24, (int) ($row['olahraga_jam'] ?? 0))),
                    'olahraga_menit' => max(0, min(59, (int) ($row['olahraga_menit'] ?? 0))),
                    'catatan' => isset($row['catatan']) ? (string) $row['catatan'] : null,
                ]);
                $counts['kesehatan']++;
            }

            foreach ($this->rows($data, 'hitera_tugas') as $row) {
                $judul = trim((string) ($row['judul'] ?? ''));
                if ($judul === '') {
                    continue;
                }
                $tanggalTarget = $this->dateOrToday($row['tanggal_target'] ?? null);
                if ($user->tugas()->where('judul', $judul)->whereDate('tanggal_target', $tanggalTarget)->exists()) {
                    continue;
                }
                $user->tugas()->create([
                    'judul' => $judul,
                    'deskripsi' => isset($row['deskripsi']) ? (string) $row['deskripsi'] : null,
                    'prioritas' => in_array($row['prioritas'] ?? null, ['rendah', 'sedang', 'tinggi'], true) ? $row['prioritas'] : 'sedang',
                    'status' => in_array($row['status'] ?? null, ['aktif', 'selesai', 'ditunda'], true) ? $row['status'] : 'aktif',
                    'tanggal_target' => $tanggalTarget,
                    'deadline' => $this->dateOrNull($row['deadline'] ?? null),
                    'waktu_deadline' => $this->timeOrNull($row['waktu_deadline'] ?? null),
                    'tanggal_selesai' => $this->dateTimeOrNull($row['tanggal_selesai'] ?? null),
                ]);
                $counts['tugas']++;
            }

            foreach ($this->rows($data, 'hitera_notifikasi_history') as $row) {
                $pesan = trim((string) ($row['pesan'] ?? ''));
                if ($pesan === '') {
                    continue;
                }
                if ($user->notifikasi()->where('pesan', $pesan)->exists()) {
                    continue;
                }
                $user->notifikasi()->create([
                    'tipe' => in_array($row['tipe'] ?? null, ['keuangan', 'kesehatan', 'tugas', 'deadline'], true) ? $row['tipe'] : 'tugas',
                    'pesan' => $pesan,
                    'is_read' => (bool) ($row['is_read'] ?? false),
                ]);
                $counts['notifikasi']++;
            }

            if (isset($data['settings']) && is_array($data['settings'])) {
                $s = $data['settings'];
                $user->hiteraSettings()->update(array_filter([
                    'bahasa' => in_array($s['bahasa'] ?? null, ['id', 'en', 'ms', 'ja', 'zh'], true) ? $s['bahasa'] : null,
                    'tema' => in_array($s['tema'] ?? null, ['dark', 'light'], true) ? $s['tema'] : null,
                    'notifikasi_enabled' => isset($s['notifikasi_enabled']) ? (bool) $s['notifikasi_enabled'] : null,
                    'keuangan_notif_enabled' => isset($s['keuangan_notif_enabled']) ? (bool) $s['keuangan_notif_enabled'] : null,
                    'kesehatan_notif_enabled' => isset($s['kesehatan_notif_enabled']) ? (bool) $s['kesehatan_notif_enabled'] : null,
                    'tugas_notif_enabled' => isset($s['tugas_notif_enabled']) ? (bool) $s['tugas_notif_enabled'] : null,
                    'keuangan_notif_time' => $this->timeOrNull($s['keuangan_notif_time'] ?? null),
                    'kesehatan_notif_time' => $this->timeOrNull($s['kesehatan_notif_time'] ?? null),
                    'tugas_notif_time' => $this->timeOrNull($s['tugas_notif_time'] ?? null),
                    'lokasi_enabled' => isset($s['lokasi_enabled']) ? (bool) $s['lokasi_enabled'] : null,
                ], fn ($v) => $v !== null));
            }

            if (isset($data['profile']) && is_array($data['profile'])) {
                $user->update(array_filter([
                    'name' => isset($data['profile']['full_name']) ? (string) $data['profile']['full_name'] : null,
                ], fn ($v) => $v !== null && $v !== ''));
            }
        });

        return back()->with('toast_success',
            "Import selesai: {$counts['transaksi']} transaksi, {$counts['kesehatan']} kesehatan, {$counts['tugas']} tugas, {$counts['notifikasi']} notifikasi.");
    }

    /** @return array<int, array<string, mixed>> */
    private function rows(array $data, string $key): array
    {
        $rows = $data[$key] ?? [];
        if (is_string($rows)) {
            $rows = json_decode($rows, true) ?: [];
        }

        return is_array($rows) ? array_values(array_filter($rows, 'is_array')) : [];
    }

    private function dateOrToday(mixed $value): string
    {
        return $this->dateOrNull($value) ?? now('Asia/Jakarta')->format('Y-m-d');
    }

    private function dateOrNull(mixed $value): ?string
    {
        if (! is_string($value) || $value === '') {
            return null;
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    private function timeOrNull(mixed $value): ?string
    {
        if (! is_string($value) || ! preg_match('/^\d{2}:\d{2}/', $value)) {
            return null;
        }

        return substr($value, 0, 5);
    }

    private function dateTimeOrNull(mixed $value): ?Carbon
    {
        if (! is_string($value) || $value === '') {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }
}
