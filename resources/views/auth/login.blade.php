<x-layouts.app>
    <div class="min-h-screen flex items-center justify-center p-4 bg-[var(--bg-primary)]">
        <x-card class="w-full max-w-[400px] p-8 md:p-10 border border-[var(--border)] shadow-2xl">
            <div class="mb-8 text-center">
                <a href="/" class="inline-block mb-4">
                    <span class="text-2xl font-bold tracking-widest text-[var(--text-primary)]">HITERA</span>
                </a>
                <h1 class="text-2xl font-bold">
                    Welcome <span class="text-[var(--accent-blue)]">Back</span>
                </h1>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-3 rounded-lg bg-rose-500/10 text-rose-500 text-sm font-medium text-center border border-rose-500/20">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <x-input label="Username / Email" type="text" name="email" :value="old('email')"
                    placeholder="Masukkan username/email" required autofocus autocomplete="username" />
                <x-input label="Password" type="password" name="password"
                    placeholder="Masukkan password" required autocomplete="current-password" />

                <x-button type="submit" class="w-full mt-2 py-3">
                    Sign In
                </x-button>
            </form>

            <div class="mt-8 text-center space-y-3">
                <p class="text-sm text-[var(--text-secondary)]">
                    Don't have an account?
                    <a href="/register" class="text-[var(--accent-blue)] font-semibold hover:underline">
                        Sign up
                    </a>
                </p>
                <p class="text-sm text-[var(--text-secondary)]">
                    <a href="/forgot-password" class="hover:text-[var(--text-primary)] transition-colors">
                        Forgot Password?
                    </a>
                </p>
            </div>
        </x-card>
    </div>
</x-layouts.app>
