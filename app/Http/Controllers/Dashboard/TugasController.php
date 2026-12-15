<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Dashboard\Concerns\HistoryPreset;
use App\Http\Requests\StoreTugasRequest;
use App\Models\Tugas;
use App\Services\HiteraNotifier;
use App\Support\HiteraFormat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TugasController extends Controller
{
    use HistoryPreset;

    public function index(Request $request): View
    {
        $filter = $request->query('filter', 'semua');
        if (! in_array($filter, ['semua', 'aktif', 'selesai'], true)) {
            $filter = 'semua';
        }

        $query = $request->user()->tugas()->latest();
        if ($filter !== 'semua') {
            $query->where('status', $filter);
        }

        $grouped = $query->get()->groupBy(fn (Tugas $t) => $t->tanggal_target->format('Y-m-d'))
            ->sortKeysDesc();

        return view('dashboard.tugas.index', [
            'filter' => $filter,
            'grouped' => $grouped,
            'isEmpty' => $grouped->isEmpty(),
        ]);
    }

    public function store(StoreTugasRequest $request, HiteraNotifier $notifier): RedirectResponse
    {
        $validated = $request->validated();

        $tugas = $request->user()->tugas()->create([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'prioritas' => $validated['prioritas'],
            'status' => 'aktif',
            'tanggal_target' => HiteraFormat::hariIni(),
            'deadline' => $validated['deadline'] ?? null,
            'waktu_deadline' => $validated['waktu_deadline'] ?? null,
        ]);

        $notifier->notify($request->user(), 'tugas', "Tugas baru ditambahkan: {$tugas->judul}");
        $notifier->discord('tugas', "📝 **Tugas Baru Ditambahkan**\n**Judul:** {$tugas->judul}\n**Deskripsi:** ".($tugas->deskripsi ?: '-')."\n**Prioritas:** {$tugas->prioritas}");

        return back()->with('toast_success', 'Tugas berhasil ditambahkan.');
    }

    public function toggle(Request $request, Tugas $tugas, HiteraNotifier $notifier): RedirectResponse
    {
        $this->authorize('update', $tugas);

        $newStatus = $tugas->status === 'selesai' ? 'aktif' : 'selesai';
        $tugas->update([
            'status' => $newStatus,
            'tanggal_selesai' => $newStatus === 'selesai' ? now() : null,
        ]);

        $notifier->discord('tugas', "✅ **Status Tugas Diubah**\n**Judul:** {$tugas->judul}\n**Status Baru:** {$newStatus}");

        return back();
    }

    public function destroy(Request $request, Tugas $tugas, HiteraNotifier $notifier): RedirectResponse
    {
        $this->authorize('delete', $tugas);

        $judul = $tugas->judul;
        $tugas->delete();

        $notifier->discord('tugas', "🗑️ **Tugas Dihapus**\n**Judul:** {$judul}");

        return back()->with('toast_success', 'Tugas berhasil dihapus.');
    }

    public function history(Request $request): View
    {
        ['preset' => $preset, 'from' => $from, 'to' => $to] = $this->resolvePreset($request);
        $filterStatus = $request->query('status', 'Semua');

        $query = $request->user()->tugas()
            ->whereDate('tanggal_target', '>=', $from)
            ->whereDate('tanggal_target', '<=', $to);

        if ($filterStatus !== 'Semua') {
            $query->where('status', mb_strtolower($filterStatus));
        }

        $grouped = $query->orderByDesc('tanggal_target')->latest()->get()
            ->groupBy(fn (Tugas $t) => $t->tanggal_target->format('Y-m-d'))
            ->sortKeysDesc();

        return view('dashboard.tugas.history', [
            'preset' => $preset,
            'fromDate' => $from,
            'toDate' => $to,
            'filterStatus' => $filterStatus,
            'grouped' => $grouped,
        ]);
    }
}
