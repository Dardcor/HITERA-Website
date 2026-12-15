@php $isPemasukan = $transaksi->isPemasukan(); @endphp
<div class="group flex items-center p-4 bg-[var(--bg-card)] border border-[var(--border)] rounded-xl hover:bg-[var(--bg-card-hover)] transition-all gap-3">
    <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 {{ $isPemasukan ? 'bg-[var(--accent-green-dim)] text-[var(--accent-green)]' : 'bg-[var(--accent-red-dim)] text-[var(--accent-red)]' }}">
        <x-icon :name="$transaksi->iconName()" size="18" />
    </div>

    <div class="flex-1 min-w-0">
        <h4 class="text-sm font-bold text-[var(--text-primary)] truncate">{{ $transaksi->kategori }}</h4>
        <p class="text-[10px] text-[var(--text-muted)] tracking-[0.5px] truncate">
            {{ $transaksi->deskripsi ?: t('no_desc') }}
        </p>
    </div>

    <div class="text-right shrink-0">
        <p class="text-[13px] font-bold flex items-center justify-end gap-0.5 {{ $isPemasukan ? 'text-[var(--accent-green)]' : 'text-[var(--accent-red)]' }}">
            <x-icon :name="$isPemasukan ? 'plus' : 'minus'" size="12" />
            {{ rupiah($transaksi->jumlah) }}
        </p>
        <p class="text-[10px] text-[var(--text-muted)]">
            {{ \App\Support\HiteraFormat::waktuTransaksi($transaksi->created_at) }}
        </p>
    </div>

    <form method="POST" action="{{ route('keuangan.destroy', $transaksi) }}" data-confirm="{{ t('delete_transaction_confirm') }}">
        @csrf
        @method('DELETE')
        <button type="submit"
            class="p-1.5 text-[var(--text-muted)] hover:text-[var(--accent-red)] md:opacity-0 md:group-hover:opacity-100 transition-all shrink-0">
            <x-icon name="trash-2" size="16" />
        </button>
    </form>
</div>
