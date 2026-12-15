<x-layouts.dashboard>
    <div class="space-y-4 md:space-y-6 animate-in fade-in duration-150 pb-20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="hidden md:block text-2xl font-bold">{{ t('daily_health') }}</h2>
                <div class="flex items-center gap-2 mt-0 md:mt-1">
                    <a href="/dashboard/kesehatan?tanggal={{ $prevTanggal }}" class="p-1 hover:bg-[var(--bg-card-hover)] rounded border border-[var(--border)]">
                        <x-icon name="chevron-left" size="16" />
                    </a>
                    <span class="text-xs font-bold text-[var(--accent-blue)]">
                        {{ \App\Support\HiteraFormat::tanggalPanjang($tanggal) }}
                    </span>
                    <a href="/dashboard/kesehatan?tanggal={{ $nextTanggal }}" class="p-1 hover:bg-[var(--bg-card-hover)] rounded border border-[var(--border)]">
                        <x-icon name="chevron-right" size="16" />
                    </a>
                </div>
            </div>
            <x-button data-modal-open="modal-kesehatan" class="flex items-center gap-2">
                <x-icon name="edit-3" size="18" /> {{ $data ? t('edit') : t('save_data') }}
            </x-button>
        </div>

        @if (! $data)
            <x-card class="flex flex-col items-center justify-center py-16 md:py-20 text-center">
                <div class="w-[72px] h-[72px] bg-[var(--bg-secondary)] rounded-full flex items-center justify-center text-[var(--accent-blue)] mb-5 md:mb-6">
                    <x-icon name="heart-pulse" size="36" />
                </div>
                <h3 class="text-xl font-bold mb-2">{{ t('data_not_filled') }}</h3>
                <p class="text-sm text-[var(--text-secondary)] max-w-xs mb-6">
                    {{ t('record_health_today') }}
                </p>
                <x-button data-modal-open="modal-kesehatan" class="px-7 py-3">
                    {{ t('save_data') }}
                </x-button>
            </x-card>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5 md:gap-4">
                <x-card class="flex flex-col justify-between gap-3 p-3.5 md:p-5 min-h-[100px]">
                    <div class="p-1.5 w-fit rounded-lg bg-cyan-500/10">
                        <x-icon name="droplet" size="18" class="text-cyan-500" />
                    </div>
                    <div>
                        <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase tracking-wider">{{ t('water_intake') }}</p>
                        <div class="flex items-baseline gap-1">
                            <span class="text-lg font-extrabold text-[var(--text-primary)]">{{ $data->air_minum ?: '-' }}</span>
                            <span class="text-[9px] text-[var(--text-muted)]">{{ mb_strtolower(t('glasses')) }}</span>
                        </div>
                    </div>
                </x-card>
                <x-card class="flex flex-col justify-between gap-3 p-3.5 md:p-5 min-h-[100px]">
                    <div class="p-1.5 w-fit rounded-lg bg-indigo-500/10">
                        <x-icon name="moon" size="18" class="text-indigo-500" />
                    </div>
                    <div>
                        <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase tracking-wider">{{ t('sleep_hours') }}</p>
                        <div class="flex items-baseline gap-1">
                            <span class="text-lg font-extrabold text-[var(--text-primary)]">{{ $data->jamTidurLabel() ?: '-' }}</span>
                            <span class="text-[9px] text-[var(--text-muted)]">{{ mb_strtolower(t('hours')) }}</span>
                        </div>
                    </div>
                </x-card>
                <x-card class="flex flex-col justify-between gap-3 p-3.5 md:p-5 min-h-[100px]">
                    <div class="p-1.5 w-fit rounded-lg bg-orange-500/10">
                        <x-icon name="dumbbell" size="18" class="text-orange-500" />
                    </div>
                    <div>
                        <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase tracking-wider">{{ t('exercise_duration') }}</p>
                        <div class="flex items-baseline gap-1">
                            <span class="text-lg font-extrabold text-[var(--text-primary)]">{{ $data->olahraga_jam ?? 0 }}{{ t('hour_short') }} {{ $data->olahraga_menit ?? 0 }}{{ t('minute_short') }}</span>
                            <span class="text-[9px] text-[var(--text-muted)]"></span>
                        </div>
                    </div>
                </x-card>
                <x-card class="flex flex-col justify-between gap-3 p-3.5 md:p-5 col-span-2 md:col-span-1 min-h-[100px]">
                    <div class="p-1.5 w-fit rounded-lg bg-amber-500/10">
                        <x-icon name="clipboard" size="18" class="text-amber-500" />
                    </div>
                    <div>
                        <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase tracking-wider">{{ t('notes') }}</p>
                        <p class="text-xs text-[var(--text-secondary)] line-clamp-2 italic">
                            {{ $data->catatan ?: '-' }}
                        </p>
                    </div>
                </x-card>
            </div>
        @endif

        <div class="pt-2 md:pt-6">
            <div class="flex justify-between items-center mb-3 md:mb-4 px-1">
                <h3 class="text-xs font-bold uppercase tracking-[1.5px]">{{ t('last_7_days') }}</h3>
                <a href="/dashboard/kesehatan/history" class="text-xs text-[var(--accent-blue)] font-bold hover:underline">
                    {{ t('see_all') }}
                </a>
            </div>
            @if ($history->isEmpty())
                <x-card class="p-5 text-center">
                    <p class="text-sm text-[var(--text-muted)] italic">
                        {{ t('no_health_history') }}
                    </p>
                </x-card>
            @else
                <div class="space-y-3">
                    @foreach ($history as $h)
                        <x-card class="p-4 md:p-5 flex flex-col gap-4">
                            <div>
                                <h4 class="text-xs font-bold text-[var(--accent-blue)]">
                                    {{ \App\Support\HiteraFormat::waktu($h->created_at) }}
                                </h4>
                            </div>
                            <div class="flex flex-wrap gap-x-6 gap-y-2">
                                <div>
                                    {{-- Sumber memakai kunci water_short yang tidak ada di kamus (tampil mentah); di sini label yang dimaksud. --}}
                                    <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase tracking-wide">{{ t('water') }}</p>
                                    <p class="text-sm font-bold mt-0.5">{{ $h->air_minum ?? '-' }} gls</p>
                                </div>
                                <div>
                                    <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase tracking-wide">{{ t('sleep') }}</p>
                                    <p class="text-sm font-bold mt-0.5">{{ $h->jamTidurLabel() ?? '-' }} {{ mb_strtolower(t('hours')) }}</p>
                                </div>
                                <div>
                                    <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase tracking-wide">{{ t('exercise') }}</p>
                                    <p class="text-sm font-bold mt-0.5">
                                        {{ $h->olahraga_jam ?? 0 }}{{ t('hour_short') }} {{ $h->olahraga_menit ?? 0 }}{{ t('minute_short') }}
                                    </p>
                                </div>
                            </div>
                            @if ($h->catatan)
                                <div class="pt-3 border-t border-[var(--border)]">
                                    <p class="text-[9px] text-[var(--text-muted)] font-bold uppercase tracking-wide">{{ t('notes') }}</p>
                                    <p class="text-xs text-[var(--text-secondary)] italic mt-1 leading-relaxed">{{ $h->catatan }}</p>
                                </div>
                            @endif
                        </x-card>
                    @endforeach
                </div>
            @endif
        </div>

        <x-modal id="modal-kesehatan" :title="$data ? t('edit') : t('save_data')">
            @include('dashboard.kesehatan.partials.kesehatan-form')
        </x-modal>
    </div>
</x-layouts.dashboard>
