<x-layouts.dashboard>
    <div class="max-w-2xl mx-auto space-y-4 md:space-y-6 animate-in fade-in duration-150 pb-20">
        <div class="flex items-center gap-4 mb-6">
            <a href="/dashboard/pengaturan" class="p-2 -ml-2 rounded-lg hover:bg-[var(--bg-secondary)] transition-colors">
                <x-icon name="chevron-left" size="24" />
            </a>
            <h2 class="text-2xl font-bold">Lokasi</h2>
        </div>

        <div class="bg-[var(--bg-card)] border border-[var(--border)] rounded-xl overflow-hidden">
            <div class="p-6">
                <div class="flex items-start gap-4">
                    <x-icon name="map-pin" size="28" class="text-[var(--accent-blue)] mt-1" />
                    <div class="flex-1">
                        <h3 class="font-semibold text-[16px] text-[var(--text-primary)]">Deteksi Lokasi Realtime</h3>
                        <p class="text-[13px] text-[var(--text-muted)] mt-1">
                            Izinkan aplikasi untuk mendeteksi lokasi Anda saat mencatat transaksi dan aktivitas.
                        </p>
                        @if ($lokasiEnabled)
                            <p id="lokasi-status" class="text-[12px] font-medium text-[var(--success)] mt-3">
                                Lokasi saat ini: Belum terdeteksi
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('pengaturan.lokasi.update') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="lokasi_enabled" value="0">
                <div class="border-t border-[var(--border)] px-6 py-4 flex items-center justify-between">
                    <span class="text-[14px] text-[var(--text-primary)]">Aktifkan Lokasi</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="lokasi-toggle" name="lokasi_enabled" value="1"
                            class="sr-only peer" @checked($lokasiEnabled)>
                        <div class="w-11 h-6 bg-[var(--bg-secondary)] rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[var(--accent-blue)]"></div>
                    </label>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
