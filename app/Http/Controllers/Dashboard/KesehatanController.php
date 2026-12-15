<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Dashboard\Concerns\HistoryPreset;
use App\Http\Requests\StoreKesehatanRequest;
use App\Services\HiteraNotifier;
use App\Support\HiteraFormat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KesehatanController extends Controller
{
    use HistoryPreset;

    public function index(Request $request): View
    {
        $user = $request->user();
        $tanggal = $request->query('tanggal', HiteraFormat::hariIni());
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $tanggal)) {
            $tanggal = HiteraFormat::hariIni();
        }

        return view('dashboard.kesehatan.index', [
            'tanggal' => $tanggal,
            'prevTanggal' => HiteraFormat::tambahHari($tanggal, -1),
            'nextTanggal' => HiteraFormat::tambahHari($tanggal, 1),
            'data' => $user->dataKesehatan()->whereDate('tanggal', $tanggal)->first(),
            // "7 hari terakhir" di sumber = 7 record terakhir (tanpa filter user;
            // di sini dibatasi milik user sendiri).
            'history' => $user->dataKesehatan()
                ->whereDate('tanggal', '>=', '2020-01-01')
                ->whereDate('tanggal', '<=', HiteraFormat::hariIni())
                ->orderByDesc('tanggal')
                ->limit(7)
                ->get(),
        ]);
    }

    public function store(StoreKesehatanRequest $request, HiteraNotifier $notifier): RedirectResponse
    {
        $validated = $request->validated();

        $data = $request->user()->dataKesehatan()->updateOrCreate(
            ['tanggal' => $validated['tanggal']],
            [
                'air_minum' => $validated['air_minum'],
                'jam_tidur' => $validated['jam_tidur'] ?? 0,
                'olahraga_jam' => $validated['olahraga_jam'],
                'olahraga_menit' => $validated['olahraga_menit'],
                'catatan' => $validated['catatan'] ?? null,
            ]
        );

        $notifier->notify(
            $request->user(),
            'kesehatan',
            "Data kesehatan {$validated['tanggal']} disimpan: {$data->air_minum} gelas air, {$data->jamTidurLabel()} jam tidur."
        );
        $notifier->discord('kesehatan', "🩺 **Data Kesehatan Disimpan**\n**Tanggal:** {$validated['tanggal']}\n**Air Minum:** {$data->air_minum} gelas\n**Tidur:** {$data->jamTidurLabel()} jam\n**Olahraga:** {$data->olahraga_jam}j {$data->olahraga_menit}m\n**Catatan:** ".($data->catatan ?: '-'));

        return back()->with('toast_success', 'Data kesehatan berhasil disimpan.');
    }

    public function history(Request $request): View
    {
        ['preset' => $preset, 'from' => $from, 'to' => $to] = $this->resolvePreset($request);

        return view('dashboard.kesehatan.history', [
            'preset' => $preset,
            'fromDate' => $from,
            'toDate' => $to,
            'history' => $request->user()->dataKesehatan()
                ->whereDate('tanggal', '>=', $from)
                ->whereDate('tanggal', '<=', $to)
                ->orderByDesc('tanggal')
                ->get(),
        ]);
    }
}
