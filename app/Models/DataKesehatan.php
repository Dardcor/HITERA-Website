<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataKesehatan extends Model
{
    use HasFactory;

    protected $table = 'data_kesehatan';

    protected $fillable = [
        'user_id',
        'tanggal',
        'air_minum',
        'jam_tidur',
        'olahraga_jam',
        'olahraga_menit',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
            'air_minum' => 'integer',
            'jam_tidur' => 'decimal:2',
            'olahraga_jam' => 'integer',
            'olahraga_menit' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Tampilkan jam tidur tanpa nol berlebih: 7.50 -> "7.5", 8.00 -> "8". */
    public function jamTidurLabel(): ?string
    {
        if ($this->jam_tidur === null) {
            return null;
        }

        return rtrim(rtrim(number_format((float) $this->jam_tidur, 2, '.', ''), '0'), '.');
    }
}
