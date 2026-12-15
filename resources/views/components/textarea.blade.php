@props(['label' => null, 'error' => null, 'name' => null])
<div class="w-full space-y-1.5">
    @if ($label)
        <label class="text-xs font-medium text-[var(--text-muted)] ml-1">{{ $label }}</label>
    @endif
    <textarea @if($name) name="{{ $name }}" @endif
        {{ $attributes->merge(['class' => 'w-full bg-[var(--bg-secondary)] border border-[var(--border)] rounded-[var(--radius-sm)] px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none focus:border-[var(--border-focus)] transition-colors min-h-[100px] resize-none disabled:opacity-50 disabled:cursor-not-allowed'.($error ? ' border-[var(--accent-red)] focus:border-[var(--accent-red)]' : '')]) }}>{{ $slot }}</textarea>
    @if ($error)
        <p class="text-[10px] text-[var(--accent-red)] ml-1 font-medium">{{ $error }}</p>
    @endif
</div>
