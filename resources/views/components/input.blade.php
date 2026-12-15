@props(['label' => null, 'error' => null, 'type' => 'text', 'name' => null])
<div class="w-full space-y-1.5">
    @if ($label)
        <label class="text-xs font-medium text-[var(--text-muted)] ml-1">{{ $label }}</label>
    @endif
    <div class="relative">
        <input type="{{ $type }}" @if($name) name="{{ $name }}" @endif
            {{ $attributes->merge(['class' => 'w-full bg-[var(--bg-secondary)] border border-[var(--border)] rounded-[var(--radius-sm)] px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none focus:border-[var(--border-focus)] transition-colors disabled:opacity-50 disabled:cursor-not-allowed'.($type === 'password' ? ' pr-10' : '').($error ? ' border-[var(--accent-red)] focus:border-[var(--accent-red)]' : '')]) }}>
        @if ($type === 'password')
            <button type="button" data-password-toggle tabindex="-1"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-[var(--text-muted)] hover:text-[var(--text-primary)] transition-colors p-1">
                <x-icon name="eye" size="16" />
                <x-icon name="eye-off" size="16" class="hidden" />
            </button>
        @endif
    </div>
    @if ($error)
        <p class="text-[10px] text-[var(--accent-red)] ml-1 font-medium">{{ $error }}</p>
    @endif
</div>
