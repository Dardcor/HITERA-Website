<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->enum('prioritas', ['rendah', 'sedang', 'tinggi'])->default('sedang');
            $table->enum('status', ['aktif', 'selesai', 'ditunda'])->default('aktif');
            $table->date('tanggal_target');
            $table->date('deadline')->nullable();
            $table->time('waktu_deadline')->nullable();
            $table->timestampTz('tanggal_selesai')->nullable();
            $table->timestampsTz();
            $table->index(['user_id', 'tanggal_target']);
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'deadline']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
