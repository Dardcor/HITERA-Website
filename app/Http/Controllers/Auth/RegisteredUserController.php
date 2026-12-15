<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        // Field "Username / Email" sama seperti versi Next.js: string bebas unik.
        $validated = $request->validate([
            'email' => ['required', 'string', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(6)],
        ], [
            'email.unique' => 'Email sudah terdaftar!',
        ]);

        $user = User::create([
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);
        $user->hiteraSettings();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('toast_success', 'Registrasi berhasil!');
    }
}
