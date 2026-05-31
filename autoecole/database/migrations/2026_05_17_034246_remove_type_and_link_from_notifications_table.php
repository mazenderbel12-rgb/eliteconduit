<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn(['TypeNotification', 'Lien']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->string('TypeNotification', 50)->collation('utf8mb4_general_ci');
            $table->string('Lien', 255)->nullable()->collation('utf8mb4_general_ci');
        });
    }
};
