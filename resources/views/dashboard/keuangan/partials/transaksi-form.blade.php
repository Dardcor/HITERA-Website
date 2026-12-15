@php
    $kategoriKeys = [
        'pemasukan' => ['cat_salary', 'cat_freelance', 'cat_investment', 'cat_gift', 'cat_other'],
        'pengeluaran' => ['cat_food', 'cat_transport', 'cat_shopping', 'cat_bills', 'cat_health', 'cat_entertainment', 'cat_education', 'cat_other'],
    ];
    $kategoriValues = [
        'pemasukan' => \App\Models\Transaksi::KATEGORI_PEMASUKAN,
        'pengeluaran' => \App\Models\Transaksi::KATEGORI_PENGELUARAN,
    ];
    $kategoriJson = [];
    foreach ($kategoriValues as $jenis => $values) {
        foreach ($values as $i => $value) {
            $kategoriJson[$jenis][] = ['value' => $value, 'label' => t($kategoriKeys[$jenis][$i])];
        }
    }
@endphp
<form id="transaksi-form" method="POST" action="{{ route('keuangan.store') }}" class="space-y-4"
    data-kategori='@json($kategoriJson)'>
    @csrf
    <input type="hidden" name="jenis" value="pengeluaran">

    <div class="flex bg-[var(--bg-secondary)] p-1 rounded-lg border border-[var(--border)]">
        <button type="button" data-jenis="pemasukan"
            class="flex-1 py-2 text-sm font-bold rounded-md transition-all text-[var(--text-muted)] hover:text-[var(--text-primary)]">
            {{ t('type_income') }}
        </button>
        <button type="button" data-jenis="pengeluaran"
            class="flex-1 py-2 text-sm font-bold rounded-md transition-all bg-[var(--accent-red)] text-white">
            {{ t('type_expense') }}
        </button>
    </div>

    <x-input :label="t('amount').' (Rp)'" type="number" name="jumlah" placeholder="0" required
        :error="$errors->first('jumlah')" />

    <x-select :label="t('category')" name="kategori" required :error="$errors->first('kategori')">
        @foreach ($kategoriValues['pengeluaran'] as $i => $value)
            <option value="{{ $value }}">{{ t($kategoriKeys['pengeluaran'][$i]) }}</option>
        @endforeach
    </x-select>

    <x-input :label="t('date')" type="date" name="tanggal" :value="$tanggal" required
        :error="$errors->first('tanggal')" />

    <x-textarea :label="t('description_optional')" name="deskripsi" :placeholder="t('ex_hint')" />

    <div class="flex flex-col md:flex-row justify-end gap-3 pt-2">
        <x-button variant="secondary" type="button" data-modal-close class="w-full md:w-auto order-2 md:order-1">{{ t('cancel') }}</x-button>
        <x-button type="submit" class="w-full md:w-auto order-1 md:order-2">{{ t('save_transaction') }}</x-button>
    </div>
</form>
