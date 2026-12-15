<x-layouts.dashboard>
    <div class="max-w-2xl mx-auto space-y-4 md:space-y-6 animate-in fade-in duration-150 pb-20">
        <div class="flex items-center gap-4">
            <a href="/dashboard/pengaturan" class="p-2 hover:bg-[var(--bg-card)] rounded-lg transition-colors">
                <x-icon name="chevron-left" size="24" />
            </a>
            <h2 class="text-2xl font-bold">{{ t('profile') }}</h2>
        </div>

        <x-card class="p-5 flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-[var(--bg-secondary)] flex items-center justify-center text-[var(--accent-blue)] border border-[var(--border)] shrink-0">
                <x-icon name="user" size="28" />
            </div>
            <div class="min-w-0">
                <h3 class="text-lg font-bold truncate">{{ $user->name ?: 'User' }}</h3>
                <p class="text-[13px] text-[var(--text-muted)] truncate">{{ $user->email }}</p>
            </div>
        </x-card>

        <x-card class="p-0 overflow-hidden">
            <div class="px-4 md:px-6 py-4 border-b border-[var(--border)] flex items-center gap-3">
                <div class="p-2 bg-[var(--bg-secondary)] rounded-lg">
                    <x-icon name="user" size="20" class="text-[var(--text-primary)]" />
                </div>
                <h4 class="font-bold text-sm md:text-base">{{ t('identity_config') }}</h4>
            </div>
            <form method="POST" action="{{ route('pengaturan.profil.update') }}" class="p-4 md:p-6 space-y-4">
                @csrf
                @method('PUT')
                <x-input :label="t('unique_alias')" type="text" name="username" :value="old('username', $user->username)"
                    placeholder="username" :error="$errors->first('username')" />
                <x-input :label="t('full_name')" type="text" name="full_name" :value="old('full_name', $user->name)"
                    :placeholder="t('full_name')" :error="$errors->first('full_name')" />
                <x-button type="submit" variant="secondary" class="w-full py-3 mt-2">
                    <x-icon name="save" size="18" class="mr-2" /> {{ t('sync_profile_btn') }}
                </x-button>
            </form>
        </x-card>

        <x-card class="p-0 overflow-hidden">
            <div class="px-4 md:px-6 py-4 border-b border-[var(--border)] flex items-center gap-3">
                <div class="p-2 bg-[var(--accent-red-dim)] rounded-lg">
                    <x-icon name="lock" size="20" class="text-[var(--accent-red)]" />
                </div>
                <h4 class="font-bold text-sm md:text-base">{{ t('password_update') }}</h4>
            </div>
            <form method="POST" action="{{ route('pengaturan.password.update') }}" class="p-4 md:p-6 space-y-4">
                @csrf
                @method('PUT')
                <x-input :label="t('new_password')" type="password" name="password"
                    placeholder="••••••••" required autocomplete="new-password" :error="$errors->first('password')" />
                <x-input :label="t('confirm_new_password')" type="password" name="password_confirmation"
                    placeholder="••••••••" required autocomplete="new-password" />
                <x-button type="submit" variant="danger" class="w-full py-3 mt-2">
                    <x-icon name="shield" size="18" class="mr-2" /> {{ t('apply_new_password') }}
                </x-button>
            </form>
        </x-card>
    </div>
</x-layouts.dashboard>
