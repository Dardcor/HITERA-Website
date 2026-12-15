<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Check constraint khusus PostgreSQL (database utama HITERA).
 * Enum Laravel di PostgreSQL sudah menjadi varchar + check constraint;
 * migration ini menambah batas nilai numerik yang sama dengan validasi form.
 */
return new class extends Migration
{
    /** @var array<string, string> nama constraint => ekspresi CHECK */
    private array $checks = [
        'transaksi_jumlah_positive' => 'ALTER TABLE transaksi ADD CONSTRAINT transaksi_jumlah_positive CHECK (jumlah > 0)',
        'data_kesehatan_air_minum_nonneg' => 'ALTER TABLE data_kesehatan ADD CONSTRAINT data_kesehatan_air_minum_nonneg CHECK (air_minum >= 0)',
        'data_kesehatan_jam_tidur_range' => 'ALTER TABLE data_kesehatan ADD CONSTRAINT data_kesehatan_jam_tidur_range CHECK (jam_tidur IS NULL OR (jam_tidur >= 0 AND jam_tidur <= 24))',
        'data_kesehatan_olahraga_jam_range' => 'ALTER TABLE data_kesehatan ADD CONSTRAINT data_kesehatan_olahraga_jam_range CHECK (olahraga_jam >= 0 AND olahraga_jam <= 24)',
        'data_kesehatan_olahraga_menit_range' => 'ALTER TABLE data_kesehatan ADD CONSTRAINT data_kesehatan_olahraga_menit_range CHECK (olahraga_menit >= 0 AND olahraga_menit <= 59)',
    ];

    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        foreach ($this->checks as $sql) {
            DB::statement($sql);
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $tables = [
            'transaksi_jumlah_positive' => 'transaksi',
            'data_kesehatan_air_minum_nonneg' => 'data_kesehatan',
            'data_kesehatan_jam_tidur_range' => 'data_kesehatan',
            'data_kesehatan_olahraga_jam_range' => 'data_kesehatan',
            'data_kesehatan_olahraga_menit_range' => 'data_kesehatan',
        ];

        foreach ($tables as $constraint => $table) {
            DB::statement("ALTER TABLE {$table} DROP CONSTRAINT IF EXISTS {$constraint}");
        }
    }
};
