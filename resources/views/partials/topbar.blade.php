@php
    $path = '/'.request()->path();
    $pageTitle = match (true) {
        str_contains($path, '/keuangan') => t('finance'),
        str_contains($path, '/kesehatan') => t('health'),
        str_contains($path, '/tugas') => t('tasks'),
        str_contains($path, '/pengaturan') => t('settings'),
        default => t('home'),
    };
@endphp
<header class="hidden md:flex h-16 border-b border-[var(--border)] bg-[var(--bg-primary)] px-4 md:px-8 items-center justify-between sticky top-0 z-30">
    <div class="flex items-center gap-4">
        <h1 class="text-lg font-bold text-[var(--text-primary)] capitalize">{{ $pageTitle }}</h1>
    </div>
    <div class="flex items-center gap-3 md:gap-6">
        <a href="/dashboard/notifikasi" class="relative p-2 text-[var(--text-muted)] hover:text-[var(--accent-blue)] transition-colors">
            <x-icon name="bell" size="20" />
            @if ($hiteraUnread ?? false)
                <span class="absolute top-1.5 right-2 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-[var(--bg-primary)]"></span>
            @endif
        </a>
    </div>
</header>

@if ($path !== '/dashboard')
    <header class="md:hidden h-14 bg-[var(--bg-primary)] px-4 flex items-center justify-between sticky top-0 z-30">
        <h1 class="text-[20px] font-bold text-[var(--text-primary)] capitalize">{{ $pageTitle }}</h1>
        <a href="/dashboard/notifikasi" class="relative p-2 text-[var(--text-muted)] hover:text-[var(--accent-blue)] transition-colors">
            <x-icon name="bell" size="20" />
            @if ($hiteraUnread ?? false)
                <span class="absolute top-1.5 right-2 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-[var(--bg-primary)]"></span>
            @endif
        </a>
    </header>
@endif
