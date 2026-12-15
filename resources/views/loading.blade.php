<x-layouts.app>
    <div class="min-h-screen flex items-center justify-center bg-[var(--bg-primary)]">
        <div class="relative flex items-center justify-center">
            <div class="absolute w-32 h-32 border-4 border-transparent border-t-[var(--accent-blue)] border-r-[var(--accent-green)] border-b-[var(--accent-red)] border-l-[var(--accent-yellow)] rounded-full animate-spin"></div>
            <img src="/logo.png" alt="HITERA" width="64" height="64" class="z-10">
        </div>
    </div>
    <script>
        setTimeout(function () { window.location.href = '/dashboard'; }, 2000);
    </script>
</x-layouts.app>
