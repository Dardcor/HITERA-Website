<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSetting extends Model
{
    protected $fillable = [
        'user_id',
        'bahasa',
        'tema',
        'notifikasi_enabled',
        'keuangan_notif_enabled',
        'kesehatan_notif_enabled',
        'tugas_notif_enabled',
        'keuangan_notif_time',
        'kesehatan_notif_time',
        'tugas_notif_time',
        'lokasi_enabled',
        'timezone',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'notifikasi_enabled' => 'boolean',
            'keuangan_notif_enabled' => 'boolean',
            'kesehatan_notif_enabled' => 'boolean',
            'tugas_notif_enabled' => 'boolean',
            'lokasi_enabled' => 'boolean',
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
