<x-layouts.dashboard>
    <div class="space-y-8 md:space-y-8 animate-in fade-in duration-150">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-[11px] md:text-sm text-[var(--accent-blue)] font-bold uppercase tracking-[1.5px] md:tracking-widest mb-1">{{ \App\Support\HiteraFormat::tanggalPanjang($tgl) }}</p>
                <h2 class="text-xl md:text-3xl font-bold text-[var(--text-primary)]">
                    {{ $greeting }}, {{ auth()->user()->displayName() }}
                </h2>
            </div>
            <div class="hidden md:flex gap-2">
                <a href="/dashboard/keuangan">
                    <x-button class="flex items-center gap-2">
                        <x-icon name="plus" size="18" /> {{ t('add_transaction') }}
                    </x-button>
                </a>
            </div>
        </div>

        <div class="flex flex-col md:grid md:grid-cols-3 gap-3 md:gap-6">
            <x-card class="relative overflow-hidden group p-5">
                <div class="flex justify-between items-start mb-4 md:mb-6">
                    <div class="p-2.5 md:p-3 bg-[var(--accent-blue-dim)] text-[var(--accent-blue)] rounded-xl">
                        <x-icon name="wallet" size="22" class="md:hidden" />
                        <x-icon name="wallet" size="24" class="hidden md:block" />
                    </div>
                    <a href="/dashboard/keuangan" class="text-[var(--text-muted)] hover:text-[var(--accent-blue)] transition-colors">
                        <x-icon name="arrow-up-right" size="20" />
                    </a>
                </div>
                <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-[1.5px] mb-1.5">{{ t('balance_now') }}</p>
                <h3 class="text-[22px] md:text-2xl font-extrabold mb-3 md:mb-4 {{ $totalSaldo >= 0 ? 'text-[var(--accent-green)]' : 'text-[var(--accent-red)]' }}">
                    {{ rupiah($totalSaldo) }}
                </h3>
                <div class="h-px bg-[var(--border)] mb-3"></div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <p class="text-[9px] text-[var(--text-muted)] uppercase tracking-wider">{{ t('income') }}</p>
                        <p class="text-[13px] font-bold text-[var(--accent-green)]">+{{ rupiah($totalPemasukan) }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] text-[var(--text-muted)] uppercase tracking-wider">{{ t('expense') }}</p>
                        <p class="text-[13px] font-bold text-[var(--accent-red)]">-{{ rupiah($totalPengeluaran) }}</p>
                    </div>
                </div>
                <div class="h-[80px] mt-4 -mx-1">
                    {{-- Padanan Recharts AreaChart (tanpa sumbu/tooltip, titik di awal & akhir) --}}
                    <svg viewBox="0 0 100 80" preserveAspectRatio="none" class="w-full h-full">
                        <defs>
                            <linearGradient id="colorSaldo" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="5%" stop-color="var(--accent-blue)" stop-opacity="0.15" />
                                <stop offset="95%" stop-color="var(--accent-blue)" stop-opacity="0" />
                            </linearGradient>
                        </defs>
                        <path d="{{ $chart['area'] }}" fill="url(#colorSaldo)" stroke="none" />
                        <path d="{{ $chart['line'] }}" fill="none" stroke="var(--accent-blue)" stroke-width="2" vector-effect="non-scaling-stroke" />
                        <circle cx="{{ $chart['first'][0] }}" cy="{{ $chart['first'][1] }}" r="3" fill="var(--accent-blue)" stroke="none" />
                        <circle cx="{{ $chart['last'][0] }}" cy="{{ $chart['last'][1] }}" r="3" fill="var(--accent-blue)" stroke="none" />
                    </svg>
                </div>
            </x-card>

            <x-card class="relative overflow-hidden group p-5">
                <div class="flex justify-between items-start mb-4 md:mb-6">
                    <div class="p-2.5 md:p-3 bg-[var(--accent-green-dim)] text-[var(--accent-green)] rounded-xl">
                        <x-icon name="heart-pulse" size="22" class="md:hidden" />
                        <x-icon name="heart-pulse" size="24" class="hidden md:block" />
                    </div>
                    <a href="/dashboard/kesehatan" class="text-[var(--text-muted)] hover:text-[var(--accent-green)] transition-colors">
                        <x-icon name="arrow-up-right" size="20" />
                    </a>
                </div>
                <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-[1.5px] mb-1.5">{{ t('health_today') }}</p>
                @if ($kesehatan)
                    <div class="space-y-2">
                        <div class="flex gap-4 text-sm font-bold text-[var(--text-primary)]">
                            <span class="flex items-center gap-1">💧 {{ $kesehatan->air_minum ?? '-' }} {{ mb_strtolower(t('glasses')) }}</span>
                            <span class="flex items-center gap-1">😴 {{ $kesehatan->jamTidurLabel() ?? '-' }} {{ mb_strtolower(t('hours')) }}</span>
                        </div>
                        <div class="flex gap-4 text-sm font-bold text-[var(--text-primary)]">
                            <span class="flex items-center gap-1">🏃 {{ $kesehatan->olahraga_jam ?? 0 }}{{ t('hour_short') }} {{ $kesehatan->olahraga_menit ?? 0 }}{{ t('minute_short') }}</span>
                        </div>
                        @if ($kesehatan->catatan)
                            <p class="text-xs text-[var(--text-secondary)] italic truncate">{{ $kesehatan->catatan }}</p>
                        @endif
                    </div>
                @else
                    <p class="text-sm text-[var(--text-secondary)] italic">{{ t('data_not_filled') }}</p>
                @endif
            </x-card>

            <x-card class="relative overflow-hidden group p-5">
                <div class="flex justify-between items-start mb-4 md:mb-6">
                    <div class="p-2.5 md:p-3 bg-[var(--accent-red-dim)] text-[var(--accent-red)] rounded-xl">
                        <x-icon name="check-square" size="22" class="md:hidden" />
                        <x-icon name="check-square" size="24" class="hidden md:block" />
                    </div>
                    <a href="/dashboard/tugas" class="text-[var(--text-muted)] hover:text-[var(--accent-red)] transition-colors">
                        <x-icon name="arrow-up-right" size="20" />
                    </a>
                </div>
                <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-[1.5px] mb-1.5">{{ t('tasks_today') }}</p>
                <div class="mb-3 md:mb-4">
                    <h3 class="text-[22px] md:text-2xl font-extrabold text-[var(--text-primary)]">
                        {{ $tugasSelesai->count() }}/{{ $tugas->count() }} {{ t('tasks') }}
                    </h3>
                    <p class="text-[9px] text-[var(--text-muted)] mt-1 uppercase tracking-wider">{{ t('filter_done') }} {{ $progressTugas }}%</p>
                </div>
                <div class="w-full h-1.5 md:h-2 bg-[var(--bg-secondary)] rounded-full overflow-hidden">
                    <div class="h-full bg-[var(--accent-red)] transition-all duration-1000 ease-out rounded-full"
                        style="width: {{ $progressTugas }}%"></div>
                </div>
                <div class="mt-2 md:mt-4">
                    <p class="text-xs text-[var(--text-secondary)]">
                        @if ($tugasAktif->count() > 0)
                            {{ $tugasAktif->count() }} {{ mb_strtolower(t('tasks')) }} {{ mb_strtolower(t('filter_active')) }}
                        @else
                            {{ t('all_tasks_done') }} 🙌
                        @endif
                    </p>
                </div>
            </x-card>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <x-card class="p-0 overflow-hidden border-[var(--border)]">
                <div class="px-4 md:px-6 py-3.5 md:py-4 border-b border-[var(--border)] flex justify-between items-center bg-[var(--bg-secondary)]/30">
                    <h4 class="font-bold text-[13px] md:text-sm">{{ t('main_tasks') }}</h4>
                    <a href="/dashboard/tugas" class="text-xs text-[var(--accent-blue)] hover:underline">{{ t('see_all') }}</a>
                </div>
                <div class="divide-y divide-[var(--border)]/50">
                    @if ($tugasAktif->isEmpty())
                        <div class="p-8 md:p-10 text-center text-[var(--text-muted)] text-sm italic">
                            {{ t('no_active_tasks') }}
                        </div>
                    @else
                        @foreach ($tugasAktif->take(5) as $tugasItem)
                            <div class="px-4 md:px-6 py-3.5 md:py-4 flex items-center gap-3 hover:bg-[var(--bg-card-hover)] transition-colors">
                                <div class="w-4 h-4 rounded border border-[var(--border)] shrink-0"></div>
                                <span class="text-sm font-medium text-[var(--text-primary)] flex-1 truncate">{{ $tugasItem->judul }}</span>
                                <span class="ml-auto text-[9px] px-2 py-0.5 rounded-full font-bold uppercase tracking-[0.5px] shrink-0 {{ $tugasItem->prioritas === 'tinggi' ? 'bg-[var(--accent-red-dim)] text-[var(--accent-red)]' : ($tugasItem->prioritas === 'sedang' ? 'bg-[var(--accent-yellow-dim)] text-[var(--accent-yellow)]' : 'bg-[var(--accent-blue-dim)] text-[var(--accent-blue)]') }}">
                                    {{ $tugasItem->prioritas === 'tinggi' ? t('priority_high') : ($tugasItem->prioritas === 'sedang' ? t('priority_medium') : t('priority_low')) }}
                                </span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </x-card>

            <x-card class="hidden lg:block p-0 overflow-hidden border-[var(--border)]">
                <div class="px-6 py-4 border-b border-[var(--border)] flex justify-between items-center bg-[var(--bg-secondary)]/30">
                    <h4 class="font-bold text-sm">{{ t('latest_activity') }}</h4>
                    <a href="/dashboard/keuangan" class="text-xs text-[var(--accent-blue)] hover:underline">{{ t('see_details') }}</a>
                </div>
                <div class="divide-y divide-[var(--border)]">
                    @if ($totalPemasukan == 0 && $totalPengeluaran == 0)
                        <div class="p-10 text-center text-[var(--text-muted)] text-sm italic">
                            {{ t('no_activity_today') }}
                        </div>
                    @else
                        <div class="p-6 space-y-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-[var(--text-muted)] mb-1">{{ t('cashflow_comparison') }}</p>
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-3 h-3 rounded-full bg-[var(--accent-green)]"></div>
                                            <span class="text-xs font-bold text-[var(--accent-green)]">{{ rupiah($totalPemasukan) }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <div class="w-3 h-3 rounded-full bg-[var(--accent-red)]"></div>
                                            <span class="text-xs font-bold text-[var(--accent-red)]">{{ rupiah($totalPengeluaran) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div class="flex justify-between text-[10px] text-[var(--text-muted)] uppercase font-bold">
                                    <span>{{ t('distribution') }}</span>
                                    <span>{{ (int) round(($totalPengeluaran / ($totalPemasukan ?: 1)) * 100) }}% {{ t('ratio') }}</span>
                                </div>
                                <div class="w-full h-3 bg-[var(--bg-secondary)] rounded-full overflow-hidden flex">
                                    <div class="h-full bg-[var(--accent-green)]"
                                        style="width: {{ ($totalPemasukan / (($totalPemasukan + $totalPengeluaran) ?: 1)) * 100 }}%"></div>
                                    <div class="h-full bg-[var(--accent-red)]"
                                        style="width: {{ ($totalPengeluaran / (($totalPemasukan + $totalPengeluaran) ?: 1)) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </x-card>
        </div>
    </div>
</x-layouts.dashboard>
