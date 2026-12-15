<x-layouts.app>
    <div class="min-h-screen flex items-center justify-center bg-[var(--bg-primary)] p-4">
        <x-card class="w-full max-w-md p-8">
            <div class="text-center mb-8">
                <img src="/logo.png" alt="HITERA" width="160" height="48" class="h-12 w-auto mx-auto mb-2">
                <p class="text-[var(--text-secondary)]">
                    Masukkan email Anda untuk menerima link reset password.
                </p>
            </div>

            @if (session('sent'))
                <div class="text-center space-y-6">
                    <div class="w-16 h-16 mx-auto bg-[var(--accent-green-dim)] text-[var(--accent-green)] rounded-full flex items-center justify-center">
                        <x-icon name="mail" size="32" />
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-[var(--text-primary)] mb-2">Email Terkirim</h3>
                        <p class="text-sm text-[var(--text-secondary)]">
                            Cek inbox email <span class="font-bold text-[var(--accent-blue)]">{{ session('sent_email') }}</span> untuk link reset password.
                        </p>
                    </div>
                    <a href="/login">
                        <x-button variant="secondary" class="w-full py-3 flex items-center justify-center gap-2">
                            <x-icon name="arrow-left" size="16" /> Kembali ke Login
                        </x-button>
                    </a>
                </div>
            @else
                @if ($errors->any())
                    <div class="mb-6 p-3 rounded-lg bg-rose-500/10 text-rose-500 text-sm font-medium text-center border border-rose-500/20">
                        {{ $errors->first() }}
                    </div>
                @endif
                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                    @csrf
                    <x-input label="Alamat Email" type="email" name="email" :value="old('email')"
                        placeholder="nama@email.com" required autofocus autocomplete="email" />

                    <x-button type="submit" class="w-full py-3 flex items-center justify-center gap-2">
                        Kirim Link Reset <x-icon name="arrow-right" size="18" />
                    </x-button>
                </form>

                <p class="text-center text-sm text-[var(--text-secondary)] mt-8">
                    <a href="/login"
                        class="text-[var(--text-muted)] hover:text-[var(--accent-blue)] transition-colors inline-flex items-center gap-2">
                        <x-icon name="arrow-left" size="14" /> Kembali ke Login
                    </a>
                </p>
            @endif
        </x-card>
    </div>
</x-layouts.app>
