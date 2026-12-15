<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_kesehatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->unsignedInteger('air_minum')->default(0);
            $table->decimal('jam_tidur', 4, 2)->nullable();
            $table->unsignedInteger('olahraga_jam')->default(0);
            $table->unsignedInteger('olahraga_menit')->default(0);
            $table->text('catatan')->nullable();
            $table->timestampsTz();
            // Satu catatan per user per hari (upsert seperti useKesehatan).
            $table->unique(['user_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_kesehatan');
    }
};
