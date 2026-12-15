<x-layouts.dashboard>
    <div class="max-w-2xl mx-auto space-y-4 md:space-y-6 animate-in fade-in duration-150 pb-20">
        <div class="flex items-center gap-4">
            <a href="/dashboard/pengaturan" class="p-2 hover:bg-[var(--bg-card)] rounded-lg transition-colors">
                <x-icon name="chevron-left" size="24" />
            </a>
            <h2 class="text-2xl font-bold">{{ t('notifications') }}</h2>
        </div>

        <div class="space-y-4">
            @foreach ([
                ['title' => 'Keuangan', 'description' => 'Pengingat untuk mencatat keuangan harian', 'icon' => 'wallet', 'fieldEnabled' => 'keuangan_notif_enabled', 'fieldTime' => 'keuangan_notif_time', 'defaultTime' => '08:00'],
                ['title' => 'Kesehatan', 'description' => 'Pengingat untuk mencatat kesehatan harian', 'icon' => 'heart-pulse', 'fieldEnabled' => 'kesehatan_notif_enabled', 'fieldTime' => 'kesehatan_notif_time', 'defaultTime' => '09:00'],
                ['title' => 'Tugas', 'description' => 'Pengingat untuk mengecek daftar tugas', 'icon' => 'check-square', 'fieldEnabled' => 'tugas_notif_enabled', 'fieldTime' => 'tugas_notif_time', 'defaultTime' => '07:00'],
            ] as $card)
                @php
                    $isEnabled = $settings->{$card['fieldEnabled']} ?? false;
                    $timeValue = substr($settings->{$card['fieldTime']} ?? $card['defaultTime'], 0, 5);
                @endphp
                <x-card class="mb-4 overflow-hidden border border-[var(--border)]">
                    <div class="p-4 flex items-start gap-3">
                        <x-icon :name="$card['icon']" size="28" class="text-[var(--text-primary)] mt-1" />
                        <div class="flex-1">
                            <h3 class="font-bold text-[var(--text-primary)] text-base">{{ $card['title'] }}</h3>
                            <p class="text-sm text-[var(--text-muted)] mt-1">{{ $card['description'] }}</p>
                        </div>
                    </div>

                    <div class="h-[1px] bg-[var(--border)] w-full"></div>

                    <form method="POST" action="{{ route('pengaturan.notifikasi.update') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="{{ $card['fieldEnabled'] }}" value="0">
                        <div class="px-4 py-2 flex items-center justify-between">
                            <span class="text-sm text-[var(--text-primary)]">Aktifkan</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="{{ $card['fieldEnabled'] }}" value="1"
                                    class="sr-only peer" data-auto-submit @checked($isEnabled)>
                                <div class="w-11 h-6 bg-[var(--bg-secondary)] border border-[var(--border)] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[var(--accent-blue)]"></div>
                            </label>
                        </div>
                    </form>

                    @if ($isEnabled)
                        <div class="h-[1px] bg-[var(--border)] w-full"></div>
                        <form method="POST" action="{{ route('pengaturan.notifikasi.update') }}">
                            @csrf
                            @method('PUT')
                            <div data-time-picker class="px-4 py-4 flex items-center justify-between group cursor-pointer relative">
                                <span class="text-sm text-[var(--text-primary)]">Jam Notifikasi</span>
                                <div class="flex items-center gap-1">
                                    <input type="time" name="{{ $card['fieldTime'] }}" value="{{ $timeValue }}"
                                        data-auto-submit
                                        class="bg-transparent text-sm font-semibold text-[var(--accent-blue)] outline-none cursor-pointer"
                                        style="color-scheme: dark">
                                    <x-icon name="chevron-right" size="16" class="text-[var(--text-muted)]" />
                                </div>
                            </div>
                        </form>
                    @endif
                </x-card>
            @endforeach
        </div>
    </div>
</x-layouts.dashboard>
