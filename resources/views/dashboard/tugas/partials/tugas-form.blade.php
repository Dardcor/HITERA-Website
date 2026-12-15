<form id="tugas-form" method="POST" action="{{ route('tugas.store') }}" class="space-y-5">
    @csrf
    <input type="hidden" name="prioritas" value="sedang">

    <x-input :label="t('task_title')" name="judul" :placeholder="t('add_new_task')" required
        :error="$errors->first('judul')" />

    <x-textarea :label="t('description_optional')" name="deskripsi" :placeholder="t('add_detail')" />

    <div class="grid grid-cols-2 gap-3">
        <div class="space-y-2">
            <label class="text-xs font-medium text-[var(--text-muted)] ml-1">{{ t('deadline_optional') }}</label>
            <div class="relative">
                <input type="date" id="tugas-deadline" name="deadline" min="{{ \App\Support\HiteraFormat::hariIni() }}"
                    class="w-full bg-[var(--bg-secondary)] border border-[var(--border)] rounded-lg px-4 py-3 text-sm text-[var(--text-primary)] focus:border-[var(--border-focus)] focus:outline-none transition-colors [color-scheme:dark]">
                <button type="button" data-clear-input="tugas-deadline"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[var(--text-muted)] hover:text-[var(--text-primary)] transition-colors">
                    <x-icon name="x" size="16" />
                </button>
            </div>
        </div>
        <div class="space-y-2">
            <label class="text-xs font-medium text-[var(--text-muted)] ml-1">Jam Deadline</label>
            <div class="relative">
                <input type="time" id="tugas-waktu-deadline" name="waktu_deadline"
                    class="w-full bg-[var(--bg-secondary)] border border-[var(--border)] rounded-lg px-4 py-3 text-sm text-[var(--text-primary)] focus:border-[var(--border-focus)] focus:outline-none transition-colors [color-scheme:dark]">
                <button type="button" data-clear-input="tugas-waktu-deadline"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[var(--text-muted)] hover:text-[var(--text-primary)] transition-colors">
                    <x-icon name="x" size="16" />
                </button>
            </div>
        </div>
    </div>

    <div class="space-y-2">
        <label class="text-xs font-medium text-[var(--text-muted)] ml-1">{{ t('priority') }}</label>
        <div class="flex bg-[var(--bg-secondary)] p-1 rounded-lg border border-[var(--border)]">
            @foreach ([['rendah', 'priority_low'], ['sedang', 'priority_medium'], ['tinggi', 'priority_high']] as [$key, $labelKey])
                <button type="button" data-prioritas="{{ $key }}"
                    class="flex-1 py-2 text-xs font-bold rounded-md transition-all capitalize {{ $key === 'sedang' ? 'bg-[var(--accent-yellow)] text-[#0a0a0f]' : 'text-[var(--text-muted)] hover:text-[var(--text-primary)]' }}">
                    {{ t($labelKey) }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-end gap-3 pt-2">
        <x-button variant="secondary" type="button" data-modal-close class="w-full md:w-auto order-2 md:order-1">{{ t('cancel') }}</x-button>
        <x-button type="submit" class="w-full md:w-auto order-1 md:order-2">{{ t('add_task_btn') }}</x-button>
    </div>
</form>
