<x-layouts.dashboard>
    <div class="space-y-4 md:space-y-6 animate-in fade-in duration-150 pb-20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="hidden md:block text-2xl font-bold">{{ t('daily_finance') }}</h2>
                <div class="flex items-center gap-2 mt-0 md:mt-1">
                    <a href="/dashboard/keuangan?tanggal={{ $prevTanggal }}" class="p-1 hover:bg-[var(--bg-card-hover)] rounded border border-[var(--border)]">
                        <x-icon name="chevron-left" size="16" />
                    </a>
                    <a href="/dashboard/keuangan" class="text-xs font-bold text-[var(--accent-blue)] cursor-pointer hover:underline">
                        {{ \App\Support\HiteraFormat::tanggalPanjang($tanggal) }}
                    </a>
                    <a href="/dashboard/keuangan?tanggal={{ $nextTanggal }}" class="p-1 hover:bg-[var(--bg-card-hover)] rounded border border-[var(--border)]">
                        <x-icon name="chevron-right" size="16" />
                    </a>
                </div>
            </div>
            <x-button data-modal-open="modal-transaksi" class="flex items-center gap-2">
                <x-icon name="plus" size="18" /> {{ t('add_transaction') }}
            </x-button>
        </div>

        <x-card class="bg-[var(--bg-card)] border-l-4 border-l-[var(--accent-blue)] p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[9px] text-[var(--text-muted)] uppercase font-bold tracking-wider mb-1">{{ t('balance_now') }}</p>
                    <h3 class="text-base md:text-xl font-extrabold text-[var(--text-primary)]">{{ rupiah($totalSaldo) }}</h3>
                </div>
                <div class="p-2 bg-[var(--accent-blue-dim)] text-[var(--accent-blue)] rounded-lg">
                    <x-icon name="wallet" size="20" />
                </div>
            </div>
        </x-card>

        <div class="grid grid-cols-2 gap-2 md:gap-4">
            <x-card class="bg-[var(--bg-card)] border-l-4 border-l-[var(--accent-green)] p-4">
                <div class="flex items-center justify-between">
                    <div class="min-w-0 flex-1">
                        <p class="text-[9px] text-[var(--text-muted)] uppercase font-bold tracking-wider mb-1">{{ t('income') }}</p>
                        <h3 class="text-sm md:text-xl font-extrabold text-[var(--accent-green)] truncate">{{ rupiah($totalPemasukan) }}</h3>
                    </div>
                    <div class="p-2 bg-[var(--accent-green-dim)] text-[var(--accent-green)] rounded-lg ml-2 shrink-0">
                        <x-icon name="trending-up" size="20" />
                    </div>
                </div>
            </x-card>

            <x-card class="bg-[var(--bg-card)] border-l-4 border-l-[var(--accent-red)] p-4">
                <div class="flex items-center justify-between">
                    <div class="min-w-0 flex-1">
                        <p class="text-[9px] text-[var(--text-muted)] uppercase font-bold tracking-wider mb-1">{{ t('expense') }}</p>
                        <h3 class="text-sm md:text-xl font-extrabold text-[var(--accent-red)] truncate">{{ rupiah($totalPengeluaran) }}</h3>
                    </div>
                    <div class="p-2 bg-[var(--accent-red-dim)] text-[var(--accent-red)] rounded-lg ml-2 shrink-0">
                        <x-icon name="trending-down" size="20" />
                    </div>
                </div>
            </x-card>
        </div>

        <div class="space-y-3 md:space-y-4">
            <div class="flex justify-between items-center px-1">
                <h3 class="text-xs font-bold text-[var(--text-primary)] uppercase tracking-[1.5px]">{{ t('transactions') }}</h3>
                <a href="/dashboard/keuangan/history" class="text-xs text-[var(--accent-blue)] font-bold hover:underline">
                    {{ t('see_all_history') }}
                </a>
            </div>

            @if ($transaksi->isEmpty())
                <x-card class="flex flex-col items-center justify-center py-12 md:py-16 text-center">
                    <div class="w-16 h-16 bg-[var(--bg-secondary)] rounded-full flex items-center justify-center text-[var(--text-muted)] mb-4">
                        <x-icon name="wallet" size="32" />
                    </div>
                    <p class="text-[var(--text-muted)] italic">{{ t('no_transactions') }}</p>
                    <button data-modal-open="modal-transaksi"
                        class="mt-3 text-sm text-[var(--text-secondary)] hover:text-[var(--text-primary)] transition-colors">
                        {{ t('add_now') }}
                    </button>
                </x-card>
            @else
                <div class="space-y-2">
                    @foreach ($transaksi as $tItem)
                        @include('dashboard.keuangan.partials.transaksi-card', ['transaksi' => $tItem])
                    @endforeach
                </div>
            @endif
        </div>

        <x-modal id="modal-transaksi" :title="t('add_transaction')">
            @include('dashboard.keuangan.partials.transaksi-form')
        </x-modal>
    </div>
</x-layouts.dashboard>
