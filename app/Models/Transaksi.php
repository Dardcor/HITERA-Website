<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    public const KATEGORI_PEMASUKAN = ['Gaji', 'Freelance', 'Investasi', 'Hadiah', 'Lainnya'];

    public const KATEGORI_PENGELUARAN = ['Makanan', 'Transport', 'Belanja', 'Tagihan', 'Kesehatan', 'Hiburan', 'Pendidikan', 'Lainnya'];

    protected $fillable = [
        'user_id',
        'jenis',
        'jumlah',
        'kategori',
        'deskripsi',
        'tanggal',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'tanggal' => 'date:Y-m-d',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPemasukan(): bool
    {
        return $this->jenis === 'pemasukan';
    }

    /** Ikon kategori — sama seperti getIcon() di TransaksiCard.tsx. */
    public function iconName(): string
    {
        $k = mb_strtolower($this->kategori);

        return match (true) {
            str_contains($k, 'makan') => 'utensils',
            str_contains($k, 'transport') => 'car',
            str_contains($k, 'belanja') => 'shopping-bag',
            str_contains($k, 'tagihan') => 'receipt',
            str_contains($k, 'kesehatan') => 'heart',
            str_contains($k, 'hiburan') => 'gamepad-2',
            str_contains($k, 'pendidikan') => 'graduation-cap',
            default => 'briefcase',
        };
    }
}
