@php
    $navItems = [
        ['name' => mb_strtoupper(t('home')), 'icon' => 'layout-dashboard', 'href' => '/dashboard'],
        ['name' => mb_strtoupper(t('finance')), 'icon' => 'wallet', 'href' => '/dashboard/keuangan'],
        ['name' => mb_strtoupper(t('health')), 'icon' => 'heart-pulse', 'href' => '/dashboard/kesehatan'],
        ['name' => mb_strtoupper(t('tasks')), 'icon' => 'check-square', 'href' => '/dashboard/tugas'],
        ['name' => mb_strtoupper(t('settings')), 'icon' => 'settings', 'href' => '/dashboard/pengaturan'],
    ];
    $path = '/'.request()->path();
@endphp
<nav class="md:hidden fixed bottom-0 left-0 right-0 bg-[var(--bg-card)] border-t border-[var(--border)] flex items-center justify-around z-[40]"
    style="padding-bottom: env(safe-area-inset-bottom, 0px)">
    @foreach ($navItems as $item)
        @php
            $isActive = $path === $item['href'] || ($item['href'] !== '/dashboard' && str_starts_with($path, $item['href']));
        @endphp
        <a href="{{ $item['href'] }}"
            class="flex flex-col items-center justify-center gap-0.5 py-2.5 min-w-[60px] transition-all {{ $isActive ? 'text-[var(--accent-blue)]' : 'text-[var(--text-muted)]' }}">
            <x-icon :name="$item['icon']" size="22" />
            <span class="text-[10px] font-bold tracking-[-0.5px]">{{ $item['name'] }}</span>
        </a>
    @endforeach
</nav>
