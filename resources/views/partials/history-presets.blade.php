@php
    $presetMap = [
        'Semua' => t('filter_all'),
        'Minggu' => t('week'),
        'Bulan' => t('month'),
        'Tahun' => t('year'),
    ];
@endphp
<div class="flex gap-2.5 overflow-x-auto pb-1 no-scrollbar">
    @foreach (['Semua', 'Minggu', 'Bulan', 'Tahun'] as $p)
        <a href="{{ $baseUrl }}?preset={{ $p }}{{ $extraQuery ?? '' }}"
            class="px-4 py-2 text-xs font-bold rounded-full border transition-all whitespace-nowrap {{ $preset === $p ? 'bg-[var(--accent-blue)] text-[var(--bg-primary)] border-[var(--accent-blue)]' : 'bg-[var(--bg-card)] text-[var(--text-muted)] border-[var(--border)] hover:border-[var(--text-muted)]' }}">
            {{ $presetMap[$p] ?? $p }}
        </a>
    @endforeach
</div>
