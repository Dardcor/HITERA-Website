<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('bahasa', 5)->default('id');
            $table->string('tema', 10)->default('dark');
            $table->boolean('notifikasi_enabled')->default(false);
            $table->boolean('keuangan_notif_enabled')->default(false);
            $table->boolean('kesehatan_notif_enabled')->default(false);
            $table->boolean('tugas_notif_enabled')->default(false);
            $table->string('keuangan_notif_time', 5)->nullable();
            $table->string('kesehatan_notif_time', 5)->nullable();
            $table->string('tugas_notif_time', 5)->nullable();
            $table->boolean('lokasi_enabled')->default(false);
            $table->string('timezone', 64)->default('Asia/Jakarta');
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
