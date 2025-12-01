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
        Schema::create('help_messages', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke User (Petani)
            // constrained() = otomatis nyambung ke tabel 'users'
            // onDelete('cascade') = kalau akun user dihapus, pesan ini juga ikut terhapus (biar gak nyampah)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Kolom Data Pesan
            $table->string('subject'); // Judul/Subjek Masalah
            $table->text('message');   // Isi Detail Pesan
            
            // Status (Untuk Admin menandai mana yang baru/sudah dibaca)
            $table->boolean('is_read')->default(false);
            
            // Mencatat waktu kirim (created_at)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('help_messages');
    }
};