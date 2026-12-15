<x-layouts.dashboard>
    <div class="max-w-2xl mx-auto space-y-4 md:space-y-6 animate-in fade-in duration-150 pb-20">
        <h2 class="text-2xl font-bold mb-6">{{ t('settings') }}</h2>

        <div class="bg-[var(--bg-card)] border border-[var(--border)] rounded-xl overflow-hidden">
            <a href="/dashboard/pengaturan/profil" class="flex items-center p-4 md:px-6 hover:bg-[var(--bg-secondary)] transition-colors border-b border-[var(--border)] group">
                <x-icon name="user" size="24" class="text-[var(--text-primary)]" />
                <span class="ml-4 font-medium flex-1">{{ t('profile') }}</span>
                <x-icon name="chevron-right" size="20" class="text-[var(--text-muted)] group-hover:text-[var(--text-primary)] transition-colors" />
            </a>

            <a href="/dashboard/pengaturan/notifikasi" class="flex items-center p-4 md:px-6 hover:bg-[var(--bg-secondary)] transition-colors border-b border-[var(--border)] group">
                <x-icon name="bell" size="24" class="text-[var(--text-primary)]" />
                <span class="ml-4 font-medium flex-1">{{ t('notifications') }}</span>
                <x-icon name="chevron-right" size="20" class="text-[var(--text-muted)] group-hover:text-[var(--text-primary)] transition-colors" />
            </a>

            <a href="/dashboard/pengaturan/lokasi" class="flex items-center p-4 md:px-6 hover:bg-[var(--bg-secondary)] transition-colors border-b border-[var(--border)] group">
                <x-icon name="map-pin" size="24" class="text-[var(--text-primary)]" />
                <span class="ml-4 font-medium flex-1">Lokasi</span>
                <x-icon name="chevron-right" size="20" class="text-[var(--text-muted)] group-hover:text-[var(--text-primary)] transition-colors" />
            </a>

            <a href="/dashboard/pengaturan/kontrol-data" class="flex items-center p-4 md:px-6 hover:bg-[var(--bg-secondary)] transition-colors border-b border-[var(--border)] group">
                <x-icon name="trash-2" size="24" class="text-[var(--text-primary)]" />
                <span class="ml-4 font-medium flex-1">{{ t('data_control') }}</span>
                <x-icon name="chevron-right" size="20" class="text-[var(--text-muted)] group-hover:text-[var(--text-primary)] transition-colors" />
            </a>

            <a href="/dashboard/pengaturan/bahasa" class="flex items-center p-4 md:px-6 hover:bg-[var(--bg-secondary)] transition-colors border-b border-[var(--border)] group">
                <x-icon name="globe" size="24" class="text-[var(--text-primary)]" />
                <span class="ml-4 font-medium flex-1">{{ t('language') }}</span>
                <x-icon name="chevron-right" size="20" class="text-[var(--text-muted)] group-hover:text-[var(--text-primary)] transition-colors" />
            </a>

            <form method="POST" action="{{ route('pengaturan.tema') }}">
                @csrf
                <input type="hidden" name="tema" value="{{ ($hiteraTheme ?? 'dark') === 'dark' ? 'light' : 'dark' }}">
                <button type="submit"
                    class="w-full flex items-center p-4 md:px-6 hover:bg-[var(--bg-secondary)] transition-colors border-b border-[var(--border)] group">
                    @if (($hiteraTheme ?? 'dark') === 'dark')
                        <x-icon name="sun" size="24" class="text-[var(--text-primary)]" />
                    @else
                        <x-icon name="moon" size="24" class="text-[var(--text-primary)]" />
                    @endif
                    <span class="ml-4 font-medium flex-1 text-left">Tema</span>
                    <span class="text-sm font-medium text-[var(--text-muted)] capitalize">{{ ($hiteraTheme ?? 'dark') === 'dark' ? 'Gelap' : 'Terang' }}</span>
                </button>
            </form>

            <button data-modal-open="modal-logout"
                class="w-full flex items-center p-4 md:px-6 hover:bg-[var(--accent-red-dim)] transition-colors text-[var(--accent-red)]">
                <x-icon name="log-out" size="24" />
                <span class="ml-4 font-medium flex-1 text-left">{{ t('logout') }}</span>
            </button>
        </div>

        <div class="text-center pt-8 md:pt-10">
            <p class="text-[10px] text-[var(--text-muted)] uppercase tracking-[2px] font-bold">HITERA Version 2.0.0</p>
            <p class="text-[10px] text-[var(--text-muted)] mt-1 tracking-[-0.3px]">&copy; 2026 Dardcor Hitera</p>
        </div>

        <x-modal id="modal-logout" :title="t('logout')">
            <div class="p-6">
                <p class="text-[var(--text-secondary)] mb-6">
                    {{ t('logout_confirm') }}
                </p>
                <div class="flex justify-end gap-3">
                    <x-button variant="ghost" type="button" data-modal-close>
                        {{ t('cancel') }}
                    </x-button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-button variant="danger" type="submit">
                            {{ t('logout') }}
                        </x-button>
                    </form>
                </div>
            </div>
        </x-modal>
    </div>
</x-layouts.dashboard>
