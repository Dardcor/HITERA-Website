<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\HiteraNotifier;
use App\Support\HiteraFormat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(Request $request, HiteraNotifier $notifier): View
    {
        $user = $request->user();

        $this->createDeadlineNotifications($request, $notifier);

        $notifications = $user->notifikasi()->latest()->get();

        // Sama seperti sumber: membuka halaman menandai semua terbaca,
        // tetapi tampilan saat ini tetap menunjukkan status sebelum dibaca.
        $user->notifikasi()->where('is_read', false)->update(['is_read' => true]);

        return view('dashboard.notifikasi.index', [
            'notifications' => $notifications,
        ]);
    }

    /** Peringatan deadline: tugas aktif yang deadline-nya hari ini/sudah lewat, sekali per hari per tugas. */
    private function createDeadlineNotifications(Request $request, HiteraNotifier $notifier): void
    {
        $user = $request->user();
        $today = HiteraFormat::hariIni();

        $due = $user->tugas()
            ->where('status', '!=', 'selesai')
            ->whereNotNull('deadline')
            ->whereDate('deadline', '<=', $today)
            ->get();

        foreach ($due as $tugas) {
            $pesan = "Tugas \"{$tugas->judul}\" mencapai deadline {$tugas->deadline->format('Y-m-d')}.";
            $alreadyToday = $user->notifikasi()
                ->where('tipe', 'deadline')
                ->where('pesan', $pesan)
                ->whereDate('created_at', $today)
                ->exists();

            if (! $alreadyToday) {
                $notifier->notify($user, 'deadline', $pesan);
            }
        }
    }
}
