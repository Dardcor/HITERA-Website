<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'prioritas',
        'status',
        'tanggal_target',
        'deadline',
        'waktu_deadline',
        'tanggal_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_target' => 'date:Y-m-d',
            'deadline' => 'date:Y-m-d',
            'tanggal_selesai' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isSelesai(): bool
    {
        return $this->status === 'selesai';
    }

    /**
     * Sama seperti isOverdue di TugasItem.tsx: tanggal deadline dibandingkan
     * dengan waktu sekarang, sehingga deadline hari ini sudah tampil overdue
     * (jam deadline tidak dipakai, persis seperti sumber).
     */
    public function isOverdue(): bool
    {
        return $this->deadline !== null
            && $this->status !== 'selesai'
            && $this->deadline->copy()->startOfDay()->isBefore(now('Asia/Jakarta'));
    }
}
