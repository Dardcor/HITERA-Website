<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_dan_halaman_auth_bisa_dibuka(): void
    {
        $this->get('/')->assertOk()->assertSee('Atur Hidup Jadi');
        $this->get('/login')->assertOk()->assertSee('Welcome');
        $this->get('/register')->assertOk()->assertSee('Join');
        $this->get('/forgot-password')->assertOk()->assertSee('Kirim Link Reset');
        $this->get('/loading')->assertOk();
    }

    public function test_tamu_dialihkan_dari_dashboard_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/dashboard/keuangan')->assertRedirect('/login');
    }

    public function test_register_dengan_username_lalu_masuk_dashboard(): void
    {
        $response = $this->post('/register', [
            'email' => 'dardcor',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'dardcor']);
        $this->assertDatabaseHas('user_settings', ['bahasa' => 'id']);
    }

    public function test_register_email_duplikat_ditolak(): void
    {
        User::factory()->create(['email' => 'sudah@ada.test']);

        $this->post('/register', [
            'email' => 'sudah@ada.test',
            'password' => 'rahasia123',
        ])->assertSessionHasErrors('email');
    }

    public function test_login_benar_dan_salah(): void
    {
        $user = User::factory()->create([
            'email' => 'user@hitera.test',
            'password' => Hash::make('password123'),
        ]);

        $this->post('/login', [
            'email' => 'user@hitera.test',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'user@hitera.test',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_login_dialihkan_dari_login_ke_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/login')
            ->assertRedirect('/dashboard');
    }

    public function test_logout_kembali_ke_landing(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/');
        $this->assertGuest();
    }
}
