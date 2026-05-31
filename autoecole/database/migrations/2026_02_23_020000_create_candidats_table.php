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
        Schema::create('candidats', function (Blueprint $table) {
            $table->uuid('Id_Candidat')->primary();
            $table->uuid('Id_Utilisateur')->index();
            $table->date('DateNaissance')->nullable();
            $table->date('DateInscription')->nullable();
            $table->string('HeureCode', 2)->collation('utf8mb4_general_ci')->nullable()->default('0');
            $table->string('HeureConduite', 2)->collation('utf8mb4_general_ci')->nullable()->default('0');
            $table->string('HeureParking', 2)->collation('utf8mb4_general_ci')->nullable()->default('0');
            $table->tinyInteger('Permis')->nullable()->default(0);
            $table->tinyInteger('CodeValide')->nullable()->default(0);
            $table->tinyInteger('ConduiteValide')->nullable()->default(0);
            $table->tinyInteger('ParkingValide')->nullable()->default(0);
            $table->string('Niveau', 50)->collation('utf8mb4_general_ci')->nullable();

            $table->foreign('Id_Utilisateur', 'fk_candidats_utilisateurs')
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
        Schema::dropIfExists('candidats');
    }
};
