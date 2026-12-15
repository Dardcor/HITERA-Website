<x-layouts.app>
    <div class="min-h-screen flex items-center justify-center p-4 bg-[var(--bg-primary)]">
        <x-card class="w-full max-w-[400px] p-8 md:p-10 border border-[var(--border)] shadow-2xl">
            <div class="mb-8 text-center">
                <a href="/" class="inline-block mb-4">
                    <span class="text-2xl font-bold tracking-widest text-[var(--text-primary)]">HITERA</span>
                </a>
                <h1 class="text-2xl font-bold">
                    Join <span class="text-[var(--accent-blue)]">HITERA</span>
                </h1>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-3 rounded-lg bg-rose-500/10 text-rose-500 text-sm font-medium text-center border border-rose-500/20">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                <x-input label="Username / Email" type="text" name="email" :value="old('email')"
                    placeholder="Masukkan username/email" required autofocus autocomplete="username" />
                <x-input label="Password" type="password" name="password"
                    placeholder="Buat password (min 6 karakter)" minlength="6" required autocomplete="new-password" />

                <x-button type="submit" class="w-full mt-2 py-3">
                    Sign Up
                </x-button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-sm text-[var(--text-secondary)]">
                    Already have an account?
                    <a href="/login" class="text-[var(--accent-blue)] font-semibold hover:underline">
                        Sign in
                    </a>
                </p>
            </div>
        </x-card>
    </div>
</x-layouts.app>
