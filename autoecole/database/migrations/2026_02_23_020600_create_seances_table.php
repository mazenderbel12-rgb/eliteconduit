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
        Schema::create('seances', function (Blueprint $table) {
            $table->uuid('Id_Seance')->primary();
            $table->uuid('Id_Candidat')->index();
            $table->uuid('Id_Personnel')->nullable()->index();
            $table->date('DateSeance')->nullable();
            $table->time('HeureSeance')->nullable();
            $table->string('TypeSeance', 50)->collation('utf8mb4_general_ci')->nullable();
            $table->string('Duree', 50)->collation('utf8mb4_general_ci')->nullable();
            $table->string('Statut', 20)->collation('utf8mb4_general_ci')->default('en_cours');
            $table->text('Remarque')->collation('utf8mb4_general_ci')->nullable();

            $table->foreign('Id_Candidat', 'fk_seances_candidats')
                ->references('Id_Candidat')
                ->on('candidats')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('Id_Personnel', 'fk_seances_personnels')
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
        Schema::dropIfExists('seances');
    }
};
