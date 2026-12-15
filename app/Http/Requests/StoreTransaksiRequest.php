<?php

namespace App\Http\Requests;

use App\Models\Transaksi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kategori = $this->input('jenis') === 'pemasukan'
            ? Transaksi::KATEGORI_PEMASUKAN
            : Transaksi::KATEGORI_PENGELUARAN;

        return [
            'jenis' => ['required', Rule::in(['pemasukan', 'pengeluaran'])],
            'jumlah' => ['required', 'numeric', 'gt:0', 'max:9999999999999'],
            'kategori' => ['required', Rule::in($kategori)],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'tanggal' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
