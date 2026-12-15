<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

/**
 * Versi Next.js hanya mensimulasikan pengiriman email (+ webhook Discord).
 * Di Laravel memakai password broker bawaan: token sekali pakai, kedaluwarsa
 * 60 menit, dikirim ke email user. Layar "Email Terkirim" dipertahankan dan
 * ditampilkan apa pun hasilnya agar tidak membocorkan email terdaftar/tidak.
 */
class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password', ['sent' => false, 'email' => '']);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        Password::sendResetLink($request->only('email'));

        return back()
            ->with('sent', true)
            ->with('sent_email', $request->input('email'))
            ->with('toast_success', 'Link reset password telah dikirim ke email Anda.');
    }
}
