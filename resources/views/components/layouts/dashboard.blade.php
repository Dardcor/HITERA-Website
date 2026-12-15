<x-layouts.app>
    <div class="flex h-screen bg-[var(--bg-primary)] overflow-hidden">
        @include('partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            @include('partials.topbar')

            <main class="flex-1 overflow-y-auto p-4 md:p-6 pb-20 md:pb-6">
                <div class="max-w-7xl mx-auto">
                    {{ $slot }}
                </div>
            </main>

            @include('partials.mobile-nav')
        </div>
    </div>
</x-layouts.app>
