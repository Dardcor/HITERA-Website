<x-layouts.app>
    <div class="min-h-screen flex items-center justify-center bg-[var(--bg-primary)] p-4">
        <x-card class="w-full max-w-md p-8">
            <div class="text-center mb-8">
                <img src="/logo.png" alt="HITERA" width="160" height="48" class="h-12 w-auto mx-auto mb-2">
                <p class="text-[var(--text-secondary)]">
                    Buat password baru untuk akun Anda.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-3 rounded-lg bg-rose-500/10 text-rose-500 text-sm font-medium text-center border border-rose-500/20">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <x-input label="Alamat Email" type="email" name="email" :value="old('email', $email)"
                    placeholder="nama@email.com" required autocomplete="email" />
                <x-input label="Password Baru" type="password" name="password"
                    placeholder="Buat password (min 6 karakter)" minlength="6" required autocomplete="new-password" />
                <x-input label="Konfirmasi Password Baru" type="password" name="password_confirmation"
                    placeholder="Ulangi password baru" minlength="6" required autocomplete="new-password" />

                <x-button type="submit" class="w-full py-3 flex items-center justify-center gap-2">
                    Simpan Password Baru <x-icon name="arrow-right" size="18" />
                </x-button>
            </form>

            <p class="text-center text-sm text-[var(--text-secondary)] mt-8">
                <a href="/login"
                    class="text-[var(--text-muted)] hover:text-[var(--accent-blue)] transition-colors inline-flex items-center gap-2">
                    <x-icon name="arrow-left" size="14" /> Kembali ke Login
                </a>
            </p>
        </x-card>
    </div>
</x-layouts.app>
