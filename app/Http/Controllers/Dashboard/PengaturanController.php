<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Middleware\SetHiteraLocale;
use App\Services\HiteraNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        return view('dashboard.pengaturan.index');
    }

    public function profil(Request $request): View
    {
        return view('dashboard.pengaturan.profil', ['user' => $request->user()]);
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'username' => ['nullable', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'full_name' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update([
            'username' => $validated['username'] ?? null,
            'name' => $validated['full_name'] ?? null,
        ]);

        return back()->with('toast_success', t('profile_synced'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        // Versi Next.js: dummy, tidak mengubah password. Di sini benar-benar diubah,
        // dengan aturan yang sama (min 8, konfirmasi harus sama).
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password.confirmed' => t('password_confirm_mismatch'),
            'password.min' => t('password_min_8'),
        ]);

        $request->user()->update(['password' => Hash::make($validated['password'])]);

        return back()->with('toast_success', t('password_applied'));
    }

    public function bahasa(Request $request): View
    {
        return view('dashboard.pengaturan.bahasa', [
            'locale' => $request->user()->hiteraSettings()->bahasa,
        ]);
    }

    public function updateBahasa(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bahasa' => ['required', Rule::in(SetHiteraLocale::LOCALES)],
        ]);

        $request->user()->hiteraSettings()->update(['bahasa' => $validated['bahasa']]);

        return back();
    }

    public function lokasi(Request $request): View
    {
        return view('dashboard.pengaturan.lokasi', [
            'lokasiEnabled' => $request->user()->hiteraSettings()->lokasi_enabled,
        ]);
    }

    public function updateLokasi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'lokasi_enabled' => ['required', 'boolean'],
        ]);

        $request->user()->hiteraSettings()->update(['lokasi_enabled' => $validated['lokasi_enabled']]);

        return back();
    }

    public function notifikasi(Request $request): View
    {
        return view('dashboard.pengaturan.notifikasi', [
            'settings' => $request->user()->hiteraSettings(),
        ]);
    }

    public function updateNotifikasi(Request $request, HiteraNotifier $notifier): RedirectResponse
    {
        $validated = $request->validate([
            'keuangan_notif_enabled' => ['sometimes', 'boolean'],
            'kesehatan_notif_enabled' => ['sometimes', 'boolean'],
            'tugas_notif_enabled' => ['sometimes', 'boolean'],
            'keuangan_notif_time' => ['sometimes', 'nullable', 'date_format:H:i'],
            'kesehatan_notif_time' => ['sometimes', 'nullable', 'date_format:H:i'],
            'tugas_notif_time' => ['sometimes', 'nullable', 'date_format:H:i'],
        ]);

        $settings = $request->user()->hiteraSettings();
        $settings->update($validated);

        $notifier->discord('settings', "⚙️ **Pengaturan Diperbarui**\n**Notifikasi Utama:** ".($settings->notifikasi_enabled ? 'Aktif' : 'Mati')."\n**Bahasa:** {$settings->bahasa}");

        return back();
    }

    public function updateTema(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tema' => ['required', Rule::in(['dark', 'light'])],
        ]);

        $request->user()->hiteraSettings()->update(['tema' => $validated['tema']]);

        return back();
    }

    public function kontrolData(): View
    {
        return view('dashboard.pengaturan.kontrol-data');
    }

    public function deleteAllData(Request $request, HiteraNotifier $notifier): RedirectResponse
    {
        $user = $request->user();

        // Sama seperti deleteAllData() sumber: transaksi, kesehatan, tugas, settings.
        // Ditambah notifikasi milik user. Akun & profil tidak dihapus.
        $user->transaksi()->delete();
        $user->dataKesehatan()->delete();
        $user->tugas()->delete();
        $user->notifikasi()->delete();
        $user->settings()->delete();
        $user->hiteraSettings();

        $notifier->discord('settings', '🚨 **PERINGATAN: Semua Data Pengguna Telah Dihapus**');

        return back()->with('toast_success', t('data_deleted_success'));
    }
}
