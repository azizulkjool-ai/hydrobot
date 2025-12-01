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
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siapa yang kirim
            $table->text('message'); // Isi pesan
            $table->timestamps(); // Waktu kirim
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
