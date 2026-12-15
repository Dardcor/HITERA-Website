<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Dashboard\Concerns\HistoryPreset;
use App\Http\Requests\StoreTransaksiRequest;
use App\Models\Transaksi;
use App\Services\HiteraNotifier;
use App\Services\KeuanganStats;
use App\Support\HiteraFormat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KeuanganController extends Controller
{
    use HistoryPreset;

    public function index(Request $request, KeuanganStats $stats): View
    {
        $user = $request->user();
        // Pemilih tanggal hanya mengubah label tanggal, sama seperti sumber:
        // daftar & total tetap sepanjang waktu (hook tidak memfilter tanggal).
        $tanggal = $request->query('tanggal', HiteraFormat::hariIni());
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $tanggal)) {
            $tanggal = HiteraFormat::hariIni();
        }

        $keuangan = $stats->forUser($user);

        return view('dashboard.keuangan.index', [
            'tanggal' => $tanggal,
            'prevTanggal' => HiteraFormat::tambahHari($tanggal, -1),
            'nextTanggal' => HiteraFormat::tambahHari($tanggal, 1),
            'transaksi' => $user->transaksi()->latest()->get(),
            'totalPemasukan' => $keuangan['totalPemasukan'],
            'totalPengeluaran' => $keuangan['totalPengeluaran'],
            'totalSaldo' => $keuangan['totalSaldo'],
        ]);
    }

    public function store(StoreTransaksiRequest $request, HiteraNotifier $notifier): RedirectResponse
    {
        $transaksi = $request->user()->transaksi()->create($request->validated());

        $notifier->notify(
            $request->user(),
            'keuangan',
            "Transaksi {$transaksi->jenis} {$transaksi->kategori} sebesar ".HiteraFormat::rupiah($transaksi->jumlah).' dicatat.'
        );
        $notifier->discord('transaksi', "💰 **Transaksi Baru**\n**Jenis:** {$transaksi->jenis}\n**Kategori:** {$transaksi->kategori}\n**Jumlah:** Rp {$transaksi->jumlah}\n**Keterangan:** ".($transaksi->deskripsi ?: '-')."\n**Tanggal:** {$transaksi->tanggal->format('Y-m-d')}");

        return back()->with('toast_success', 'Transaksi berhasil ditambahkan.');
    }

    public function destroy(Request $request, Transaksi $transaksi, HiteraNotifier $notifier): RedirectResponse
    {
        $this->authorize('delete', $transaksi);

        $jenis = $transaksi->jenis;
        $jumlah = $transaksi->jumlah;
        $transaksi->delete();

        $notifier->discord('transaksi', "🗑️ **Transaksi Dihapus**\n**Jenis:** {$jenis}\n**Jumlah:** Rp {$jumlah}");

        return back()->with('toast_success', 'Transaksi berhasil dihapus.');
    }

    public function history(Request $request): View
    {
        ['preset' => $preset, 'from' => $from, 'to' => $to] = $this->resolvePreset($request);
        $filterJenis = $request->query('jenis', 'Semua');

        // Catatan: versi Next.js membaca kunci localStorage yang salah
        // (hitera_keuangan_transaksi) sehingga history selalu kosong.
        // Di sini data user yang benar ditampilkan.
        $query = $request->user()->transaksi()
            ->whereDate('tanggal', '>=', $from)
            ->whereDate('tanggal', '<=', $to);

        if ($filterJenis !== 'Semua') {
            $query->where('jenis', mb_strtolower($filterJenis));
        }

        $transaksi = $query->orderByDesc('tanggal')->latest()->get();
        $grouped = $transaksi->groupBy(fn (Transaksi $t) => $t->tanggal->format('Y-m-d'));

        return view('dashboard.keuangan.history', [
            'preset' => $preset,
            'fromDate' => $from,
            'toDate' => $to,
            'filterJenis' => $filterJenis,
            'grouped' => $grouped,
        ]);
    }
}
