<?php

namespace Database\Factories;

use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaksi>
 */
class TransaksiFactory extends Factory
{
    public function definition(): array
    {
        $jenis = fake()->randomElement(['pemasukan', 'pengeluaran']);

        return [
            'user_id' => User::factory(),
            'jenis' => $jenis,
            'jumlah' => fake()->numberBetween(10000, 1000000),
            'kategori' => fake()->randomElement(
                $jenis === 'pemasukan' ? Transaksi::KATEGORI_PEMASUKAN : Transaksi::KATEGORI_PENGELUARAN
            ),
            'deskripsi' => fake()->sentence(3),
            'tanggal' => now('Asia/Jakarta')->format('Y-m-d'),
        ];
    }
}
