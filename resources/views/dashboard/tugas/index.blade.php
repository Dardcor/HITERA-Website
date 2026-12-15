<x-layouts.dashboard>
    <div class="space-y-4 md:space-y-6 animate-in fade-in duration-150 pb-20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="hidden md:block text-2xl font-bold">{{ t('tasks') }}</h2>
            </div>
            <x-button data-modal-open="modal-tugas" class="flex items-center gap-2">
                <x-icon name="plus" size="18" /> {{ t('add_task') }}
            </x-button>
        </div>

        <div class="space-y-4">
            <div class="flex items-center justify-between gap-4 px-1">
                <div class="flex bg-[var(--bg-secondary)] p-1 rounded-lg border border-[var(--border)] overflow-x-auto flex-1">
                    @foreach (['semua', 'aktif', 'selesai'] as $f)
                        <a href="/dashboard/tugas?filter={{ $f }}"
                            class="flex-1 text-center px-3.5 md:px-4 py-2 text-xs font-bold rounded-md transition-all whitespace-nowrap capitalize {{ $filter === $f ? 'bg-[var(--bg-card)] text-[var(--accent-blue)] shadow-sm' : 'text-[var(--text-muted)] hover:text-[var(--text-primary)]' }}">
                            {{ $f === 'semua' ? t('filter_all') : ($f === 'aktif' ? t('filter_active') : t('filter_done')) }}
                        </a>
                    @endforeach
                </div>
            </div>

            @if ($isEmpty)
                <x-card class="flex flex-col items-center justify-center py-16 md:py-20 text-center">
                    <div class="w-16 h-16 bg-[var(--bg-secondary)] rounded-full flex items-center justify-center text-[var(--text-muted)] mb-4">
                        <x-icon name="list-todo" size="32" />
                    </div>
                    <p class="text-[var(--text-muted)] italic">{{ t('no_tasks') }}</p>
                </x-card>
            @else
                <div class="space-y-4">
                    @foreach ($grouped as $date => $items)
                        <div>
                            <p class="text-xs font-bold text-[var(--accent-blue)] mb-2 tracking-wide">
                                {{ \App\Support\HiteraFormat::tanggalGroup($date) }}
                            </p>
                            <div class="space-y-2">
                                @foreach ($items as $tItem)
                                    @include('dashboard.tugas.partials.tugas-item', ['tugas' => $tItem])
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <x-modal id="modal-tugas" :title="t('add_task')">
            @include('dashboard.tugas.partials.tugas-form')
        </x-modal>
    </div>
</x-layouts.dashboard>
