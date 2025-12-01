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
        Schema::create('actuator_status', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('tool_number');
            $table->boolean('grow_light_active')->default(false);
            $table->integer('grow_light_duration_minutes')->nullable(); // Total durasi dalam menit
            $table->integer('grow_light_remaining_minutes')->nullable(); // Sisa waktu dalam menit
            $table->integer('grow_light_intensity')->nullable(); // Intensitas dalam lumens
            $table->timestamp('grow_light_started_at')->nullable();
            $table->boolean('fan_active')->default(false);
            $table->integer('fan_duration_minutes')->nullable(); // Total durasi dalam menit
            $table->integer('fan_remaining_minutes')->nullable(); // Sisa waktu dalam menit
            $table->timestamp('fan_started_at')->nullable();
            $table->timestamps();
            
            $table->unique(['user_id', 'tool_number']);
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actuator_status');
    }
};
