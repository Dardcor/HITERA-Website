@php
    $menuItems = [
        ['name' => t('home'), 'icon' => 'layout-dashboard', 'href' => '/dashboard'],
        ['name' => t('finance'), 'icon' => 'wallet', 'href' => '/dashboard/keuangan'],
        ['name' => t('health'), 'icon' => 'heart-pulse', 'href' => '/dashboard/kesehatan'],
        ['name' => t('tasks'), 'icon' => 'check-square', 'href' => '/dashboard/tugas'],
    ];
    $path = '/'.request()->path();
@endphp
<aside id="sidebar" class="hidden md:flex flex-col bg-[var(--bg-card)] border-r border-[var(--border)] transition-all duration-300 w-64">
    <div id="sidebar-header" class="p-4 flex items-center transition-all justify-between px-6 py-6">
        <img id="sidebar-logo" src="/logo.png" alt="HITERA" width="100" height="32" class="h-8 w-auto">
        <button id="sidebar-toggle" type="button"
            class="p-2 rounded-lg hover:bg-[var(--bg-card-hover)] text-[var(--text-muted)] hover:text-[var(--text-primary)] transition-all"
            title="{{ t('close_sidebar') }}">
            <span id="sidebar-icon-menu" class="hidden"><x-icon name="menu" size="24" /></span>
            <span id="sidebar-icon-close"><x-icon name="x" size="20" /></span>
        </button>
    </div>

    <nav class="flex-1 px-3 space-y-1 mt-4">
        @foreach ($menuItems as $item)
            @php
                $isActive = $path === $item['href'] || ($item['href'] !== '/dashboard' && str_starts_with($path, $item['href']));
            @endphp
            <a href="{{ $item['href'] }}"
                class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg transition-all group relative {{ $isActive ? 'bg-[var(--accent-blue-dim)] text-[var(--accent-blue)] border-l-4 border-[var(--accent-blue)]' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-card-hover)] hover:text-[var(--text-primary)]' }}">
                <x-icon :name="$item['icon']" size="20"
                    class="transition-colors {{ $isActive ? 'text-[var(--accent-blue)]' : 'text-[var(--text-muted)] group-hover:text-[var(--text-primary)]' }}" />
                <span class="sidebar-label text-sm font-bold tracking-tight capitalize">{{ $item['name'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="p-4 border-t border-[var(--border)] space-y-1">
        <a href="/dashboard/pengaturan"
            class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-lg text-[var(--text-secondary)] hover:bg-[var(--bg-card-hover)] hover:text-[var(--text-primary)] transition-all group">
            <x-icon name="settings" size="20" class="text-[var(--text-muted)] group-hover:text-[var(--text-primary)]" />
            <span class="sidebar-label text-sm font-medium capitalize">{{ t('settings') }}</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="sidebar-link w-full flex items-center gap-3 px-3 py-3 rounded-lg text-[var(--accent-red)] hover:bg-[var(--accent-red-dim)] transition-all group">
                <x-icon name="log-out" size="20" />
                <span class="sidebar-label text-sm font-medium capitalize">{{ t('logout') }}</span>
            </button>
        </form>
    </div>
</aside>
