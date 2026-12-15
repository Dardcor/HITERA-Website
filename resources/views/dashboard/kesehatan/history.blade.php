<x-layouts.dashboard>
    <div class="space-y-4 md:space-y-6 animate-in fade-in duration-150 pb-20">
        <div class="flex items-center gap-3 md:gap-4 -ml-2 md:ml-0">
            <a href="/dashboard/kesehatan" class="p-2 hover:bg-[var(--bg-card-hover)] rounded-full transition-colors">
                <x-icon name="chevron-left" size="24" class="text-[var(--text-primary)]" />
            </a>
            <h2 class="text-[20px] md:text-2xl font-bold text-[var(--text-primary)]">{{ t('health_history') }}</h2>
        </div>

        @include('partials.history-presets', [
            'baseUrl' => '/dashboard/kesehatan/history',
            'preset' => $preset,
        ])

        <x-card class="p-4 md:p-6">
            <form method="GET" action="/dashboard/kesehatan/history"
                class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-4 items-end">
                <x-input :label="t('from_date')" type="date" name="from" :value="$fromDate" />
                <x-input :label="t('to_date')" type="date" name="to" :value="$toDate" />
                <x-button type="submit" class="flex items-center justify-center gap-2 py-3 md:py-2 col-span-2 md:col-span-1">
                    <x-icon name="search" size="18" /> {{ t('search') }}
                </x-button>
            </form>
        </x-card>

        <div class="space-y-3.5 mt-2">
            @if ($history->isEmpty())
                <div class="py-20 text-center text-[var(--text-muted)] italic">
                    {{ t('no_health_history_period') }}
                </div>
            @else
                @foreach ($history as $h)
                    <x-card class="p-4 md:p-5 flex flex-col gap-4">
                        <div class="flex justify-between items-center px-1">
                            <h4 class="text-[11px] font-bold text-[var(--text-muted)] uppercase tracking-[1.5px]">{{ \App\Support\HiteraFormat::waktu($h->created_at) }}</h4>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <div class="flex items-center gap-3 p-3 bg-[var(--bg-secondary)] rounded-xl border border-[var(--border)]">
                                <div class="p-1.5 bg-cyan-500/10 rounded-lg">
                                    <x-icon name="droplet" size="14" class="text-cyan-500" />
                                </div>
                                <div>
                                    <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase">{{ t('water') }}</p>
                                    <p class="text-sm font-bold">{{ $h->air_minum ?: '0' }} <span class="text-[10px] font-normal opacity-70">gls</span></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-[var(--bg-secondary)] rounded-xl border border-[var(--border)]">
                                <div class="p-1.5 bg-indigo-500/10 rounded-lg">
                                    <x-icon name="moon" size="14" class="text-indigo-500" />
                                </div>
                                <div>
                                    <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase">{{ t('sleep') }}</p>
                                    <p class="text-sm font-bold">{{ $h->jamTidurLabel() ?: '0' }} <span class="text-[10px] font-normal opacity-70">{{ mb_strtolower(t('hours')) }}</span></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-[var(--bg-secondary)] rounded-xl border border-[var(--border)] col-span-2 sm:col-span-1">
                                <div class="p-1.5 bg-emerald-500/10 rounded-lg">
                                    <x-icon name="dumbbell" size="14" class="text-emerald-500" />
                                </div>
                                <div>
                                    <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase">{{ t('exercise') }}</p>
                                    <p class="text-sm font-bold">
                                        {{ $h->olahraga_jam ?? 0 }}{{ t('hour_short') }} {{ $h->olahraga_menit ?? 0 }}{{ t('minute_short') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        @if ($h->catatan)
                            <div class="p-3 bg-[var(--bg-secondary)]/50 rounded-lg border border-[var(--border)] border-dashed">
                                <div class="flex items-center gap-2 mb-1">
                                    <x-icon name="clipboard" size="12" class="text-amber-500" />
                                    <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase">{{ t('notes') }}</p>
                                </div>
                                <p class="text-[11px] text-[var(--text-secondary)] italic leading-relaxed">{{ $h->catatan }}</p>
                            </div>
                        @endif
                    </x-card>
                @endforeach
            @endif
        </div>
    </div>
</x-layouts.dashboard>
