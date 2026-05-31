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
        Schema::create('messages', function (Blueprint $table) {
            $table->uuid('Id_Message')->primary();
            $table->uuid('Id_Expediteur')->index();
            $table->uuid('Id_Destinataire')->index();
            $table->text('Contenu')->collation('utf8mb4_general_ci');
            $table->tinyInteger('EstLu')->default(0);
            $table->dateTime('DateEnvoi')->useCurrent();
            $table->dateTime('DateLecture')->nullable();

            $table->foreign('Id_Expediteur', 'fk_messages_expediteur')
                ->references('Id_Utilisateur')
                ->on('utilisateurs')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('Id_Destinataire', 'fk_messages_destinataire')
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
        Schema::dropIfExists('messages');
    }
};
