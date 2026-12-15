@props(['id', 'title', 'size' => 'md'])
@php
    $sizes = ['sm' => 'max-w-sm', 'md' => 'max-w-md', 'lg' => 'max-w-lg', 'xl' => 'max-w-xl'];
@endphp
<div id="{{ $id }}" data-modal class="hidden fixed inset-0 z-50 flex items-end md:items-center justify-center md:p-4">
    <div data-modal-close class="absolute inset-0 bg-black/60 backdrop-blur-sm animate-in fade-in duration-200"></div>
    <div class="relative w-full bg-[var(--bg-card)] border border-[var(--border)] shadow-2xl overflow-hidden rounded-t-2xl md:rounded-[var(--radius)] animate-in md:zoom-in-95 slide-in-from-bottom-4 duration-200 max-h-[90vh] md:max-h-none {{ $sizes[$size] }}">
        <div class="flex items-center justify-between px-6 py-4 border-b border-[var(--border)]">
            <h3 class="text-lg font-bold text-[var(--text-primary)]">{{ $title }}</h3>
            <button type="button" data-modal-close class="p-1 text-[var(--text-muted)] hover:text-[var(--text-primary)] transition-colors">
                <x-icon name="x" size="22" />
            </button>
        </div>
        <div class="px-6 py-5 max-h-[70vh] overflow-y-auto">
            {{ $slot }}
        </div>
        @isset($footer)
            <div class="px-6 py-4 border-t border-[var(--border)] flex justify-end gap-3 bg-[var(--bg-secondary)]/50">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
