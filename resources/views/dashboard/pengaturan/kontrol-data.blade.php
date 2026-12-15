<x-layouts.dashboard>
    <div class="max-w-2xl mx-auto space-y-4 md:space-y-6 animate-in fade-in duration-150 pb-20">
        <div class="flex items-center gap-4">
            <a href="/dashboard/pengaturan" class="p-2 hover:bg-[var(--bg-card)] rounded-lg transition-colors">
                <x-icon name="chevron-left" size="24" />
            </a>
            <h2 class="text-2xl font-bold">{{ t('data_control') }}</h2>
        </div>

        {{-- Tambahan konversi Laravel: export/import untuk migrasi dari localStorage lama.
             Halaman sumber hanya punya zona bahaya di bawah. --}}
        <div class="border border-[var(--border)] rounded-xl bg-[var(--bg-card)] p-4 md:p-6">
            <h3 class="text-lg font-bold text-[var(--text-primary)] mb-2">Export &amp; Import Data</h3>
            <p class="text-[var(--text-secondary)] mb-6 leading-relaxed">
                Unduh semua data Anda sebagai JSON, atau import data dari versi lama (localStorage)
                dengan format kunci <code>hitera_transaksi</code>, <code>hitera_kesehatan</code>,
                <code>hitera_tugas</code>, dan <code>hitera_notifikasi_history</code>.
                Data duplikat akan dilewati dan data masuk ke akun yang sedang login.
            </p>
            <div class="flex flex-col md:flex-row gap-3">
                <a href="{{ route('pengaturan.kontrol-data.export') }}" class="flex-1">
                    <x-button variant="secondary" class="w-full font-bold">Export JSON</x-button>
                </a>
            </div>
            <form method="POST" action="{{ route('pengaturan.kontrol-data.import') }}"
                enctype="multipart/form-data" class="mt-4 space-y-3">
                @csrf
                <input type="file" name="file" accept="application/json,.json"
                    class="w-full text-sm text-[var(--text-secondary)] file:mr-3 file:px-4 file:py-2 file:rounded-[var(--radius-sm)] file:border file:border-[var(--border)] file:bg-[var(--bg-secondary)] file:text-[var(--text-primary)] file:font-semibold">
                <x-textarea name="json" placeholder='Atau tempel JSON di sini, contoh: {"hitera_transaksi": [...]}' />
                <x-button type="submit" class="w-full font-bold">Import JSON</x-button>
            </form>
        </div>

        <div class="border border-[var(--accent-red-dim)] rounded-xl bg-[var(--bg-card)] p-4 md:p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-2 bg-[var(--accent-red-dim)] rounded-lg text-[var(--accent-red)]">
                    <x-icon name="alert-triangle" size="24" />
                </div>
                <h3 class="text-lg font-bold text-[var(--accent-red)]">{{ t('danger_zone') }}</h3>
            </div>

            <p class="text-[var(--text-secondary)] mb-6 leading-relaxed">
                {{ t('danger_zone_desc') }}
            </p>

            <x-button variant="danger" class="w-full font-bold" data-modal-open="modal-hapus-data">
                {{ t('delete_all_data') }}
            </x-button>
        </div>

        <x-modal id="modal-hapus-data" :title="t('delete_all_data')">
            <div class="p-6">
                <p class="text-[var(--text-secondary)] mb-6">
                    {{ t('delete_confirm_message') }}
                </p>
                <div class="flex justify-end gap-3">
                    <x-button variant="ghost" type="button" data-modal-close>
                        {{ t('cancel') }}
                    </x-button>
                    <form method="POST" action="{{ route('pengaturan.kontrol-data.delete') }}">
                        @csrf
                        @method('DELETE')
                        <x-button variant="danger" type="submit">
                            {{ t('delete_all') }}
                        </x-button>
                    </form>
                </div>
            </div>
        </x-modal>
    </div>
</x-layouts.dashboard>
