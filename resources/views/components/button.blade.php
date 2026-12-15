@props(['variant' => 'primary', 'type' => 'button', 'loading' => false])
@php
    $variants = [
        'primary' => 'bg-[var(--accent-blue)] text-[#0a0a0f] hover:opacity-90',
        'secondary' => 'border border-[var(--border)] text-[var(--text-secondary)] hover:border-[var(--border-focus)] hover:text-[var(--text-primary)]',
        'ghost' => 'text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-card-hover)]',
        'danger' => 'bg-[var(--accent-red)] text-white hover:opacity-90',
    ];
@endphp
<button type="{{ $type }}" @disabled($loading)
    {{ $attributes->merge(['class' => 'flex items-center justify-center font-semibold px-5 py-2.5 rounded-[var(--radius-sm)] transition-all text-sm disabled:opacity-50 disabled:cursor-not-allowed '.$variants[$variant]]) }}>
    @if ($loading)
        <span class="w-5 h-5 border-2 border-current border-t-transparent rounded-full animate-spin mr-2"></span>
    @endif
    {{ $slot }}
</button>
