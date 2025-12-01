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
    Schema::table('help_messages', function (Blueprint $table) {
        $table->boolean('is_admin_reply')->default(false)->after('message'); 
        // False = Petani Kirim, True = Admin Balas
    });
}

    public function down(): void
{
    Schema::table('help_messages', function (Blueprint $table) {
        $table->dropColumn('is_admin_reply');
    });
}
};
