<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('parameter_triggers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('tool_number'); // Meja/Alat (1-8)
            $table->string('parameter'); // ph, tds, suhu, level_air, cahaya
            $table->string('trigger_type'); // 'tinggi' atau 'rendah'
            $table->float('target_value'); // Nilai target saat trigger aktif
            $table->integer('duration_seconds'); // Durasi trigger dalam detik
            $table->timestamp('started_at'); // Waktu mulai trigger
            $table->timestamp('expires_at'); // Waktu selesai trigger
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['user_id', 'tool_number', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parameter_triggers');
    }
};
