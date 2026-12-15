<x-layouts.dashboard>
    <div class="space-y-4 md:space-y-6 animate-in fade-in duration-150 pb-20">
        <div class="flex items-center gap-3 md:gap-4 -ml-2 md:ml-0">
            <a href="/dashboard/keuangan" class="p-2 hover:bg-[var(--bg-card-hover)] rounded-full transition-colors">
                <x-icon name="chevron-left" size="24" class="text-[var(--text-primary)]" />
            </a>
            <h2 class="text-[20px] md:text-2xl font-bold text-[var(--text-primary)]">{{ t('transaction_history') }}</h2>
        </div>

        @include('partials.history-presets', [
            'baseUrl' => '/dashboard/keuangan/history',
            'preset' => $preset,
            'extraQuery' => $filterJenis !== 'Semua' ? '&jenis='.$filterJenis : '',
        ])

        <x-card class="p-4 md:p-6">
            <form method="GET" action="/dashboard/keuangan/history"
                class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 items-end">
                <x-input :label="t('from_date')" type="date" name="from" :value="$fromDate" class="text-xs sm:text-sm" />
                <x-input :label="t('to_date')" type="date" name="to" :value="$toDate" class="text-xs sm:text-sm" />
                <x-select :label="t('type_filter')" name="jenis" class="text-xs sm:text-sm">
                    @foreach (['Semua', 'Pemasukan', 'Pengeluaran'] as $opt)
                        <option @selected($filterJenis === $opt)>{{ $opt }}</option>
                    @endforeach
                </x-select>
                <x-button type="submit" class="flex items-center justify-center gap-2 py-3 md:py-2 col-span-2 md:col-span-1">
                    <x-icon name="search" size="18" /> {{ t('search') }}
                </x-button>
            </form>
        </x-card>

        <div class="space-y-6 md:space-y-8 mt-2">
            @if ($grouped->isEmpty())
                <div class="py-20 text-center text-[var(--text-muted)] italic">
                    {{ t('no_data_period') }}
                </div>
            @else
                @foreach ($grouped as $date => $items)
                    @php
                        $dailyIncoming = $items->where('jenis', 'pemasukan')->sum(fn ($i) => (float) $i->jumlah);
                        $dailyOutgoing = $items->where('jenis', 'pengeluaran')->sum(fn ($i) => (float) $i->jumlah);
                    @endphp
                    <div class="space-y-2.5">
                        <div class="flex justify-between items-center px-1">
                            <h3 class="text-[11px] font-bold text-[var(--text-muted)] uppercase tracking-[1.5px]">{{ \App\Support\HiteraFormat::tanggalPanjang($date) }}</h3>
                            <div class="flex gap-2.5 text-[10px] font-bold">
                                <span class="text-[var(--accent-green)]">+{{ rupiah($dailyIncoming) }}</span>
                                <span class="text-[var(--accent-red)]">-{{ rupiah($dailyOutgoing) }}</span>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            @foreach ($items as $tItem)
                                @php $isPemasukan = $tItem->isPemasukan(); @endphp
                                <div class="flex items-center gap-3 p-3.5 bg-[var(--bg-card)] border border-[var(--border)] rounded-xl">
                                    <div class="w-2 h-2 rounded-full shrink-0 {{ $isPemasukan ? 'bg-[var(--accent-green)]' : 'bg-[var(--accent-red)]' }}"></div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold text-[var(--text-primary)] truncate">{{ $tItem->kategori }}</p>
                                        <p class="text-[10px] text-[var(--text-muted)] truncate">{{ $tItem->deskripsi ?: '-' }}</p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="text-sm font-bold {{ $isPemasukan ? 'text-[var(--accent-green)]' : 'text-[var(--accent-red)]' }}">
                                            {{ $isPemasukan ? '+' : '-' }} {{ rupiah($tItem->jumlah) }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</x-layouts.dashboard>
