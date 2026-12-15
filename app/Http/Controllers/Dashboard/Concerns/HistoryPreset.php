<?php

namespace App\Http\Controllers\Dashboard\Concerns;

use App\Support\HiteraFormat;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Preset rentang tanggal halaman history, sama seperti applyPreset() di Next.js:
 * Minggu = 7 hari terakhir, Bulan = 1 bulan, Tahun = 1 tahun, Semua = sejak 2020.
 */
trait HistoryPreset
{
    /** @return array{preset: string, from: string, to: string} */
    protected function resolvePreset(Request $request): array
    {
        $today = HiteraFormat::hariIni();
        $preset = $request->query('preset', 'Minggu');

        if ($request->filled('from') || $request->filled('to')) {
            return [
                'preset' => '',
                'from' => $request->query('from', '2020-01-01'),
                'to' => $request->query('to', $today),
            ];
        }

        $now = HiteraFormat::nowWib();
        $from = match ($preset) {
            'Minggu' => $now->copy()->subDays(7)->format('Y-m-d'),
            'Bulan' => $now->copy()->subMonth()->format('Y-m-d'),
            'Tahun' => $now->copy()->subYear()->format('Y-m-d'),
            default => '2020-01-01',
        };

        return ['preset' => $preset, 'from' => $from, 'to' => $today];
    }
}
