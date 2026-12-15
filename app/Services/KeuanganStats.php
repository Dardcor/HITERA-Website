<?php

namespace App\Services;

use App\Models\User;
use App\Support\HiteraFormat;

/**
 * Padanan perhitungan di useKeuangan.ts:
 * total pemasukan/pengeluaran/saldo sepanjang waktu + tren saldo 7 hari
 * (saldo berjalan dihitung mundur dari saldo saat ini).
 */
class KeuanganStats
{
    /**
     * @return array{totalPemasukan: float, totalPengeluaran: float, totalSaldo: float,
     *               trendSaldo: array<int, array{tanggal: string, saldo: float}>}
     */
    public function forUser(User $user): array
    {
        $rows = $user->transaksi()->get(['jenis', 'jumlah', 'tanggal']);

        $in = 0.0;
        $out = 0.0;
        $dailyChange = [];

        foreach ($rows as $row) {
            $amount = (float) $row->jumlah;
            $date = $row->tanggal->format('Y-m-d');
            if ($row->jenis === 'pemasukan') {
                $in += $amount;
                $dailyChange[$date] = ($dailyChange[$date] ?? 0) + $amount;
            } else {
                $out += $amount;
                $dailyChange[$date] = ($dailyChange[$date] ?? 0) - $amount;
            }
        }

        $balance = $in - $out;
        $trend = [];
        $running = $balance;
        $today = HiteraFormat::nowWib();

        for ($i = 0; $i < 7; $i++) {
            $dateStr = $today->copy()->subDays($i)->format('Y-m-d');
            array_unshift($trend, ['tanggal' => $dateStr, 'saldo' => $running]);
            $running -= $dailyChange[$dateStr] ?? 0;
        }

        return [
            'totalPemasukan' => $in,
            'totalPengeluaran' => $out,
            'totalSaldo' => $balance,
            'trendSaldo' => $trend,
        ];
    }
}
