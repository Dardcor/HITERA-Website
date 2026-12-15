<x-layouts.app>
    <div class="min-h-screen bg-[var(--bg-primary)] overflow-x-hidden">
        <nav class="fixed top-0 left-0 right-0 z-50 bg-[var(--bg-primary)]/80 backdrop-blur-md border-b border-[var(--border)] transition-all">
            <div class="container mx-auto px-6 py-4 flex items-center justify-between">
                <a href="/" class="flex items-center gap-3">
                    <img src="/logo.png" alt="HITERA Logo" width="40" height="40" class="h-10 w-auto">
                    <span class="text-xl md:text-2xl font-bold tracking-widest text-[var(--text-primary)]">HITERA</span>
                </a>
                <div class="flex items-center gap-3 md:gap-4">
                    <a href="/login">
                        <x-button variant="ghost" class="hidden sm:flex">Masuk</x-button>
                    </a>
                    <a href="/register">
                        <x-button>Daftar</x-button>
                    </a>
                </div>
            </div>
        </nav>

        <section class="container mx-auto px-6 pt-32 md:pt-40 pb-32 flex flex-col items-center text-center">
            <h1 class="text-5xl md:text-7xl font-bold text-[var(--text-primary)] mb-6 tracking-tight leading-tight max-w-4xl animate-in fade-in slide-in-from-bottom-6 duration-700 delay-100">
                Atur Hidup Jadi <span class="text-[var(--accent-blue)]">Lebih Mudah</span> &amp; Presisi
            </h1>
            <p class="text-[var(--text-secondary)] text-lg md:text-xl max-w-2xl mb-10 animate-in fade-in slide-in-from-bottom-8 duration-700 delay-200">
                Aplikasi personal life-management untuk mengontrol keuangan, memantau kesehatan, dan mengelola tugas harian Anda dalam satu tempat yang futuristik.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 animate-in fade-in slide-in-from-bottom-10 duration-700 delay-300">
                <a href="/register">
                    <x-button class="px-10 py-4 text-base rounded-xl flex items-center gap-2">
                        Buka Akun Gratis <x-icon name="arrow-right" size="18" />
                    </x-button>
                </a>
                <a href="/login">
                    <x-button variant="secondary" class="px-10 py-4 text-base rounded-xl">
                        Masuk ke Dashboard
                    </x-button>
                </a>
            </div>
        </section>

        <section class="container mx-auto px-6 py-24 border-t border-[var(--border)]">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <x-card class="p-10 hover:border-[var(--accent-blue)] transition-all">
                    <div class="w-14 h-14 bg-[var(--accent-blue-dim)] text-[var(--accent-blue)] rounded-2xl flex items-center justify-center mb-6">
                        <x-icon name="wallet" size="28" />
                    </div>
                    <h3 class="text-xl font-bold mb-3">Keuangan</h3>
                    <p class="text-[var(--text-secondary)]">Pencatatan pemasukan dan pengeluaran harian dengan ringkasan saldo yang akurat.</p>
                </x-card>

                <x-card class="p-10 hover:border-[var(--accent-green)] transition-all">
                    <div class="w-14 h-14 bg-[var(--accent-green-dim)] text-[var(--accent-green)] rounded-2xl flex items-center justify-center mb-6">
                        <x-icon name="heart-pulse" size="28" />
                    </div>
                    <h3 class="text-xl font-bold mb-3">Kesehatan</h3>
                    <p class="text-[var(--text-secondary)]">Pantau berat badan, asupan air, jam tidur, dan metrik kesehatan lainnya setiap hari.</p>
                </x-card>

                <x-card class="p-10 hover:border-[var(--accent-red)] transition-all">
                    <div class="w-14 h-14 bg-[var(--accent-red-dim)] text-[var(--accent-red)] rounded-2xl flex items-center justify-center mb-6">
                        <x-icon name="check-square" size="28" />
                    </div>
                    <h3 class="text-xl font-bold mb-3">Tugas</h3>
                    <p class="text-[var(--text-secondary)]">Kelola daftar kegiatan dengan prioritas dan pantau progress penyelesaiannya.</p>
                </x-card>
            </div>
        </section>

        <section class="container mx-auto px-6 py-24 bg-[var(--bg-secondary)] rounded-[var(--radius)] mb-24">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-4">Kenapa HITERA?</h2>
                <p class="text-[var(--text-secondary)]">Didesain untuk efisiensi dan fokus maksimal.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="flex flex-col items-center text-center">
                    <x-icon name="shield" size="32" class="text-[var(--accent-blue)] mb-4" />
                    <h4 class="font-bold mb-2">Privasi Terjamin</h4>
                    <p class="text-sm text-[var(--text-muted)]">Data Anda tersimpan aman secara lokal di perangkat Anda via localStorage.</p>
                </div>
                <div class="flex flex-col items-center text-center">
                    <x-icon name="zap" size="32" class="text-[var(--accent-blue)] mb-4" />
                    <h4 class="font-bold mb-2">Cepat &amp; Ringan</h4>
                    <p class="text-sm text-[var(--text-muted)]">Aplikasi Next.js 14 yang dioptimalkan untuk performa maksimal di semua device.</p>
                </div>
                <div class="flex flex-col items-center text-center">
                    <x-icon name="smartphone" size="32" class="text-[var(--accent-blue)] mb-4" />
                    <h4 class="font-bold mb-2">Siap PWA</h4>
                    <p class="text-sm text-[var(--text-muted)]">Akses seperti aplikasi native langsung dari smartphone Anda.</p>
                </div>
            </div>
        </section>

        <footer class="container mx-auto px-6 py-12 border-t border-[var(--border)] text-center text-[var(--text-muted)] text-sm">
            <p>&copy; 2026 HITERA Application. Dibuat dengan presisi.</p>
        </footer>
    </div>
</x-layouts.app>
