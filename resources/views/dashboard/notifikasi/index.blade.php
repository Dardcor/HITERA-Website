<x-layouts.dashboard>
    <div class="max-w-3xl mx-auto space-y-6 animate-in fade-in duration-150 pb-20">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold">Riwayat Notifikasi</h2>
            @if ($notifications->isNotEmpty())
                <span class="text-sm text-[var(--text-muted)] flex items-center gap-1">
                    <x-icon name="check-circle-2" size="16" /> Semua dibaca
                </span>
            @endif
        </div>

        @if ($notifications->isEmpty())
            <div class="text-center py-20">
                <x-icon name="bell" size="48" class="mx-auto text-[var(--text-muted)] mb-4 opacity-50" />
                <p class="text-[var(--text-muted)]">Belum ada notifikasi.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($notifications as $notif)
                    @php
                        $colorClass = $notif->is_read ? 'text-[var(--text-muted)]' : 'text-[var(--accent-blue)]';
                        $icon = match ($notif->tipe) {
                            'keuangan' => 'wallet',
                            'kesehatan' => 'heart-pulse',
                            'tugas' => 'check-square',
                            'deadline' => 'clock',
                            default => 'bell',
                        };
                    @endphp
                    <x-card class="p-4 transition-colors {{ $notif->is_read ? 'opacity-70' : 'border-[var(--accent-blue)] bg-[var(--accent-blue-dim)]/10' }}">
                        <div class="flex gap-4">
                            <div class="mt-1">
                                <x-icon :name="$icon" size="24" class="{{ $notif->tipe === 'deadline' ? 'text-[var(--accent-red)]' : $colorClass }}" />
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start mb-1">
                                    <h4 class="font-semibold capitalize {{ ! $notif->is_read ? 'text-[var(--accent-blue)]' : '' }}">
                                        {{ $notif->tipe === 'deadline' ? 'Peringatan Deadline!' : $notif->tipe }}
                                    </h4>
                                    <span class="text-xs text-[var(--text-muted)] whitespace-nowrap ml-2">
                                        {{ \App\Support\HiteraFormat::waktuNotifikasi($notif->created_at) }}
                                    </span>
                                </div>
                                <p class="text-sm text-[var(--text-secondary)]">{{ $notif->pesan }}</p>
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.dashboard>
