<?php

namespace Database\Factories;

use App\Models\DataKesehatan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DataKesehatan>
 */
class DataKesehatanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'tanggal' => now('Asia/Jakarta')->format('Y-m-d'),
            'air_minum' => fake()->numberBetween(0, 12),
            'jam_tidur' => fake()->randomFloat(1, 4, 10),
            'olahraga_jam' => fake()->numberBetween(0, 2),
            'olahraga_menit' => fake()->randomElement([0, 15, 30, 45]),
            'catatan' => fake()->sentence(),
        ];
    }
}
