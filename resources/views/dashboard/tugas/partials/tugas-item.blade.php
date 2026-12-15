@php
    $isSelesai = $tugas->isSelesai();
    $prioritasColor = [
        'tinggi' => 'bg-[var(--accent-red)]',
        'sedang' => 'bg-[var(--accent-yellow)]',
        'rendah' => 'bg-[var(--accent-blue)]',
    ];
    $isOverdue = $tugas->isOverdue();
@endphp
<div class="group p-4 bg-[var(--bg-card)] border border-[var(--border)] rounded-xl transition-all {{ $isSelesai ? 'opacity-60' : 'hover:border-[var(--border-focus)]' }}">
    <div class="flex items-center gap-3.5">
        <form method="POST" action="{{ route('tugas.toggle', $tugas) }}">
            @csrf
            @method('PATCH')
            <button type="submit"
                class="w-6 h-6 rounded-md border flex items-center justify-center transition-all shrink-0 {{ $isSelesai ? 'bg-[var(--accent-green)] border-[var(--accent-green)] text-[#0a0a0f]' : 'border-[var(--border)] hover:border-[var(--accent-blue)] text-transparent' }}">
                <x-icon name="check" size="14" />
            </button>
        </form>

        <div class="flex-1 min-w-0">
            <h4 class="text-sm font-bold truncate {{ $isSelesai ? 'line-through text-[var(--text-muted)] decoration-[var(--text-muted)]' : '' }}">
                {{ $tugas->judul }}
            </h4>
            <div class="flex items-center gap-1.5 mt-0.5">
                <x-icon name="clock" size="10" class="text-[var(--text-muted)]" />
                <span class="text-[10px] text-[var(--text-muted)] font-medium">
                    Dibuat: {{ \App\Support\HiteraFormat::waktu($tugas->created_at) }}
                </span>
            </div>
            @if ($tugas->deskripsi)
                <p class="text-[10px] text-[var(--text-muted)] line-clamp-1 truncate mt-0.5">
                    {{ $tugas->deskripsi }}
                </p>
            @endif
        </div>

        <div class="w-2 h-2 rounded-full shrink-0 {{ $prioritasColor[$tugas->prioritas] }}"
            title="Prioritas: {{ $tugas->prioritas }}"></div>

        <form method="POST" action="{{ route('tugas.destroy', $tugas) }}" data-confirm="{{ t('delete_task_confirm') }}">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="p-1.5 text-[var(--text-muted)] hover:text-[var(--accent-red)] md:opacity-0 md:group-hover:opacity-100 transition-all shrink-0">
                <x-icon name="trash-2" size="16" />
            </button>
        </form>
    </div>

    @if ($tugas->deadline)
        <div class="flex items-center gap-1.5 mt-2 ml-10">
            <x-icon name="clock" size="11" class="{{ $isOverdue ? 'text-[var(--accent-red)]' : 'text-[var(--text-muted)]' }}" />
            <span class="text-[10px] {{ $isOverdue ? 'text-[var(--accent-red)] font-bold' : 'text-[var(--text-muted)]' }}">
                {{ t('deadline') }}: {{ \App\Support\HiteraFormat::tanggalSingkat($tugas->deadline) }}
            </span>
        </div>
    @endif
</div>
