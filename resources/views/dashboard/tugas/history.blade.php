<x-layouts.dashboard>
    <div class="space-y-4 md:space-y-6 animate-in fade-in duration-150 pb-20">
        <div class="flex items-center gap-3 md:gap-4 -ml-2 md:ml-0">
            <a href="/dashboard/tugas" class="p-2 hover:bg-[var(--bg-card-hover)] rounded-full transition-colors">
                <x-icon name="chevron-left" size="24" class="text-[var(--text-primary)]" />
            </a>
            <h2 class="text-[20px] md:text-2xl font-bold text-[var(--text-primary)]">{{ t('task_history') }}</h2>
        </div>

        @include('partials.history-presets', [
            'baseUrl' => '/dashboard/tugas/history',
            'preset' => $preset,
            'extraQuery' => $filterStatus !== 'Semua' ? '&status='.$filterStatus : '',
        ])

        <x-card class="p-4 md:p-6">
            <form method="GET" action="/dashboard/tugas/history"
                class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 items-end">
                <x-input :label="t('from_date')" type="date" name="from" :value="$fromDate" />
                <x-input :label="t('to_date')" type="date" name="to" :value="$toDate" />
                <x-select :label="t('status_filter')" name="status">
                    @foreach (['Semua', 'Selesai', 'Aktif', 'Ditunda'] as $opt)
                        <option @selected($filterStatus === $opt)>{{ $opt }}</option>
                    @endforeach
                </x-select>
                <x-button type="submit" class="flex items-center justify-center gap-2 py-3 md:py-2 col-span-2 md:col-span-1">
                    <x-icon name="search" size="18" /> {{ t('filter_btn') }}
                </x-button>
            </form>
        </x-card>

        <div class="space-y-6 md:space-y-8 mt-2">
            @if ($grouped->isEmpty())
                <div class="py-20 text-center text-[var(--text-muted)] italic">
                    {{ t('no_task_history_period') }}
                </div>
            @else
                @foreach ($grouped as $date => $items)
                    @php $finishedCount = $items->where('status', 'selesai')->count(); @endphp
                    <div class="space-y-2.5">
                        <div class="flex justify-between items-center px-1">
                            <h3 class="text-[11px] font-bold text-[var(--text-muted)] uppercase tracking-[1.5px]">{{ \App\Support\HiteraFormat::tanggalPanjang($date) }}</h3>
                            <p class="text-[10px] font-bold text-[var(--accent-blue)]">
                                {{ $finishedCount }}/{{ $items->count() }} Selesai
                            </p>
                        </div>
                        <div class="space-y-1.5">
                            @foreach ($items as $tItem)
                                @php $isSelesai = $tItem->isSelesai(); @endphp
                                <div class="flex items-center gap-3 p-3.5 bg-[var(--bg-card)] border border-[var(--border)] rounded-xl transition-all {{ $isSelesai ? 'opacity-60' : '' }}">
                                    <div class="w-2 h-2 rounded-full shrink-0 {{ $tItem->prioritas === 'tinggi' ? 'bg-[var(--accent-red)]' : ($tItem->prioritas === 'sedang' ? 'bg-[var(--accent-yellow)]' : 'bg-[var(--accent-blue)]') }}"></div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold truncate {{ $isSelesai ? 'line-through text-[var(--text-muted)]' : '' }}">{{ $tItem->judul }}</p>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <x-icon name="clock" size="10" class="text-[var(--text-muted)]" />
                                            <span class="text-[10px] text-[var(--text-muted)] font-medium">
                                                Dibuat: {{ \App\Support\HiteraFormat::waktu($tItem->created_at) }}
                                            </span>
                                        </div>
                                        @if ($tItem->deskripsi)
                                            <p class="text-[10px] text-[var(--text-muted)] truncate mt-0.5">{{ $tItem->deskripsi }}</p>
                                        @endif
                                    </div>
                                    <div class="shrink-0">
                                        @if ($isSelesai)
                                            <x-icon name="check-circle-2" size="16" class="text-[var(--accent-green)]" />
                                        @else
                                            <x-icon name="clock" size="16" class="text-[var(--text-muted)]" />
                                        @endif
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
