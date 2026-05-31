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
        Schema::create('examens', function (Blueprint $table) {
            $table->uuid('Id_Examen')->primary();
            $table->uuid('Id_Candidat')->index();
            $table->uuid('Id_Personnel')->index();
            $table->date('DateExamen')->nullable();
            $table->time('HeureExamen')->nullable();
            $table->string('TypeExamen', 50)->collation('utf8mb4_general_ci')->nullable();
            $table->string('Lieu', 150)->collation('utf8mb4_general_ci')->nullable();
            $table->string('Resultat', 50)->collation('utf8mb4_general_ci')->nullable();

            $table->foreign('Id_Candidat', 'fk_examens_candidats')
                ->references('Id_Candidat')
                ->on('candidats')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('Id_Personnel', 'fk_examens_personnels')
                ->references('Id_Personnel')
                ->on('personnels')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('examens');
    }
};
