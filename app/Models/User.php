<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function settings(): HasOne
    {
        return $this->hasOne(UserSetting::class);
    }

    /** Ambil settings, buat default seperti useSettings versi Next.js bila belum ada. */
    public function hiteraSettings(): UserSetting
    {
        return $this->settings()->firstOrCreate([], [
            'bahasa' => 'id',
            'tema' => 'dark',
            'notifikasi_enabled' => false,
            'keuangan_notif_enabled' => false,
            'kesehatan_notif_enabled' => false,
            'tugas_notif_enabled' => false,
            'lokasi_enabled' => false,
        ]);
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function dataKesehatan(): HasMany
    {
        return $this->hasMany(DataKesehatan::class);
    }

    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class);
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    /** Nama tampilan di dashboard: nama profil, atau bagian sebelum @ dari email/username. */
    public function displayName(): string
    {
        if ($this->name) {
            return $this->name;
        }

        return explode('@', (string) $this->email)[0];
    }
}
