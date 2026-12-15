<form method="POST" action="{{ route('kesehatan.store') }}" class="space-y-6">
    @csrf
    <input type="hidden" name="tanggal" value="{{ $tanggal }}">

    <div class="space-y-2">
        <label class="text-xs font-medium text-[var(--text-muted)] ml-1">{{ t('water_intake') }} (250ml)</label>
        <div data-counter data-min="0" data-max="100" data-step="1"
            class="flex items-center gap-4 bg-[var(--bg-secondary)] border border-[var(--border)] rounded-lg p-3">
            <input type="hidden" name="air_minum" value="{{ $data?->air_minum ?? 0 }}">
            <x-button type="button" variant="ghost" class="p-2 h-auto" data-counter-dec>
                <x-icon name="minus" size="18" />
            </x-button>
            <div class="flex-1 text-center font-bold text-lg"><span data-counter-value>{{ $data?->air_minum ?? 0 }}</span> <span class="text-xs text-[var(--text-muted)]">{{ t('water_unit') }}</span></div>
            <x-button type="button" variant="ghost" class="p-2 h-auto" data-counter-inc>
                <x-icon name="plus" size="18" />
            </x-button>
        </div>
    </div>

    <x-input :label="t('sleep_hours').' ('.mb_strtolower(t('hours')).')'" type="number" step="0.5" name="jam_tidur"
        :value="$data?->jamTidurLabel() ?? ''" placeholder="7.5" :error="$errors->first('jam_tidur')" />

    <div class="space-y-2">
        <label class="text-xs font-medium text-[var(--text-muted)] ml-1">{{ t('exercise_duration') }}</label>
        <div class="flex gap-2.5">
            <div data-counter data-min="0" data-max="24" data-step="1"
                class="flex-1 flex items-center gap-2 bg-[var(--bg-secondary)] border border-[var(--border)] rounded-lg p-2.5">
                <input type="hidden" name="olahraga_jam" value="{{ $data?->olahraga_jam ?? 0 }}">
                <x-button type="button" variant="ghost" class="p-1.5 h-auto" data-counter-dec>
                    <x-icon name="minus" size="16" />
                </x-button>
                <div class="flex-1 text-center font-bold text-base"><span data-counter-value>{{ $data?->olahraga_jam ?? 0 }}</span> <span class="text-[10px] text-[var(--text-muted)]">{{ t('exercise_jam') }}</span></div>
                <x-button type="button" variant="ghost" class="p-1.5 h-auto" data-counter-inc>
                    <x-icon name="plus" size="16" />
                </x-button>
            </div>
            <div data-counter data-min="0" data-max="55" data-step="5"
                class="flex-1 flex items-center gap-2 bg-[var(--bg-secondary)] border border-[var(--border)] rounded-lg p-2.5">
                <input type="hidden" name="olahraga_menit" value="{{ $data?->olahraga_menit ?? 0 }}">
                <x-button type="button" variant="ghost" class="p-1.5 h-auto" data-counter-dec>
                    <x-icon name="minus" size="16" />
                </x-button>
                <div class="flex-1 text-center font-bold text-base"><span data-counter-value>{{ $data?->olahraga_menit ?? 0 }}</span> <span class="text-[10px] text-[var(--text-muted)]">{{ t('exercise_mnt') }}</span></div>
                <x-button type="button" variant="ghost" class="p-1.5 h-auto" data-counter-inc>
                    <x-icon name="plus" size="16" />
                </x-button>
            </div>
        </div>
    </div>

    <x-textarea :label="t('notes')" name="catatan" :placeholder="t('how_feeling')">{{ $data?->catatan }}</x-textarea>

    <div class="flex flex-col md:flex-row justify-end gap-3 pt-2">
        <x-button variant="secondary" type="button" data-modal-close class="w-full md:w-auto order-2 md:order-1">{{ t('cancel') }}</x-button>
        <x-button type="submit" class="w-full md:w-auto order-1 md:order-2">{{ t('save_health_data') }}</x-button>
    </div>
</form>
