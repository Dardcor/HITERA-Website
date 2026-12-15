<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo lokal (ubah password setelah login pertama).
        $user = User::factory()->create([
            'name' => 'Demo HITERA',
            'username' => 'demo',
            'email' => 'demo@hitera.test',
        ]);

        $user->hiteraSettings();
    }
}
