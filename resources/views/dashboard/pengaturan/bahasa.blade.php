<x-layouts.dashboard>
    <div class="max-w-2xl mx-auto space-y-4 md:space-y-6 animate-in fade-in duration-150 pb-20">
        <div class="flex items-center gap-4">
            <a href="/dashboard/pengaturan" class="p-2 hover:bg-[var(--bg-card)] rounded-lg transition-colors">
                <x-icon name="chevron-left" size="24" />
            </a>
            <h2 class="text-2xl font-bold">{{ t('language') }}</h2>
        </div>

        <div class="space-y-3">
            @foreach ([
                ['value' => 'id', 'label' => 'Indonesia', 'flag' => 'https://flagcdn.com/id.svg'],
                ['value' => 'en', 'label' => 'English', 'flag' => 'https://flagcdn.com/gb.svg'],
                ['value' => 'ms', 'label' => 'Malaysia', 'flag' => 'https://flagcdn.com/my.svg'],
                ['value' => 'ja', 'label' => 'Japan', 'flag' => 'https://flagcdn.com/jp.svg'],
                ['value' => 'zh', 'label' => 'China', 'flag' => 'https://flagcdn.com/cn.svg'],
            ] as $option)
                @php $isSelected = $locale === $option['value']; @endphp
                <form method="POST" action="{{ route('pengaturan.bahasa.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="bahasa" value="{{ $option['value'] }}">
                    <button type="submit"
                        class="w-full flex items-center justify-between p-4 rounded-xl border transition-all {{ $isSelected ? 'bg-[var(--bg-card)] border-[var(--accent-blue)] border-2' : 'bg-[var(--bg-card)] border-[var(--border)] hover:border-[var(--accent-blue)]' }}">
                        <span class="text-base flex items-center gap-3 {{ $isSelected ? 'font-bold' : '' }}">
                            <span class="w-8 h-6 relative rounded-sm overflow-hidden border border-[var(--border)] block">
                                <img src="{{ $option['flag'] }}" alt="Flag of {{ $option['label'] }}"
                                    class="w-full h-full object-cover">
                            </span>
                            <span>{{ $option['label'] }}</span>
                        </span>
                        @if ($isSelected)
                            <x-icon name="check" size="20" class="text-[var(--accent-blue)]" />
                        @endif
                    </button>
                </form>
            @endforeach
        </div>
    </div>
</x-layouts.dashboard>
