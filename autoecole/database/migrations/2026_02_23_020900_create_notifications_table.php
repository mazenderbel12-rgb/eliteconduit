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
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('Id_Notification')->primary();
            $table->uuid('Id_Utilisateur')->index();
            $table->string('TypeNotification', 50)->collation('utf8mb4_general_ci');
            $table->string('Titre', 150)->collation('utf8mb4_general_ci')->nullable();
            $table->text('Message')->collation('utf8mb4_general_ci');
            $table->string('Lien', 255)->nullable()->collation('utf8mb4_general_ci');
            $table->tinyInteger('EstLue')->default(0);
            $table->dateTime('DateCreation')->useCurrent();
            $table->dateTime('DateLecture')->nullable();

            $table->foreign('Id_Utilisateur', 'fk_notifications_utilisateurs')
                ->references('Id_Utilisateur')
                ->on('utilisateurs')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
