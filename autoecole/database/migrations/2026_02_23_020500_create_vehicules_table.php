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
        Schema::create('vehicules', function (Blueprint $table) {
            $table->uuid('Id_Vehicule')->primary();
            $table->string('Matricule', 50)->collation('utf8mb4_general_ci')->index();
            $table->string('Marque', 100)->collation('utf8mb4_general_ci')->nullable();
            $table->string('Modele', 100)->collation('utf8mb4_general_ci')->nullable();
            $table->tinyInteger('Disponibilite')->nullable()->default(1);
        });

        Schema::table('personnels', function (Blueprint $table) {
            $table->foreign('Id_Vehicule', 'fk_personnels_vehicules')
                ->references('Id_Vehicule')
                ->on('vehicules')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personnels', function (Blueprint $table) {
            $table->dropForeign('fk_personnels_vehicules');
        });

        Schema::dropIfExists('vehicules');
    }
};
