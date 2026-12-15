<?php

namespace Database\Factories;

use App\Models\Tugas;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tugas>
 */
class TugasFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'judul' => fake()->sentence(3),
            'deskripsi' => fake()->sentence(),
            'prioritas' => fake()->randomElement(['rendah', 'sedang', 'tinggi']),
            'status' => 'aktif',
            'tanggal_target' => now('Asia/Jakarta')->format('Y-m-d'),
            'deadline' => null,
            'waktu_deadline' => null,
            'tanggal_selesai' => null,
        ];
    }
}
