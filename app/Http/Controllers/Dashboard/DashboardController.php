<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\KeuanganStats;
use App\Support\HiteraFormat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, KeuanganStats $stats): View
    {
        $user = $request->user();
        $tgl = HiteraFormat::hariIni();
        $hour = HiteraFormat::nowWib()->hour;

        $greeting = match (true) {
            $hour < 11 => t('greeting_morning'),
            $hour < 15 => t('greeting_afternoon'),
            $hour < 18 => t('greeting_evening'),
            default => t('greeting_night'),
        };

        $tugas = $user->tugas()->latest()->get();
        $tugasAktif = $tugas->where('status', 'aktif')->values();
        $tugasSelesai = $tugas->where('status', 'selesai')->values();
        $progressTugas = $tugas->count() > 0
            ? (int) round(($tugasSelesai->count() / $tugas->count()) * 100)
            : 0;

        $keuangan = $stats->forUser($user);

        return view('dashboard.index', [
            'tgl' => $tgl,
            'greeting' => $greeting,
            'totalPemasukan' => $keuangan['totalPemasukan'],
            'totalPengeluaran' => $keuangan['totalPengeluaran'],
            'totalSaldo' => $keuangan['totalSaldo'],
            'trendSaldo' => $keuangan['trendSaldo'],
            'chart' => HiteraFormat::areaChartPaths($keuangan['trendSaldo']),
            'kesehatan' => $user->dataKesehatan()->whereDate('tanggal', $tgl)->first(),
            'tugas' => $tugas,
            'tugasAktif' => $tugasAktif,
            'tugasSelesai' => $tugasSelesai,
            'progressTugas' => $progressTugas,
        ]);
    }
}
