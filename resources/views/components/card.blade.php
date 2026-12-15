@props(['hoverable' => false])
<div {{ $attributes->merge(['class' => 'bg-[var(--bg-card)] border border-[var(--border)] rounded-[var(--radius)] p-5 shadow-[var(--shadow)] transition-colors'.($hoverable ? ' hover:bg-[var(--bg-card-hover)] cursor-pointer' : '')]) }}>
    {{ $slot }}
</div>
