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
        Schema::create('personnels', function (Blueprint $table) {
            $table->uuid('Id_Personnel')->primary();
            $table->uuid('Id_Utilisateur')->index();
            $table->string('Fonction', 100)->collation('utf8mb4_general_ci')->nullable();
            $table->uuid('Id_Vehicule')->nullable()->index();

            $table->foreign('Id_Utilisateur', 'fk_personnels_utilisateurs')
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
        Schema::dropIfExists('personnels');
    }
};
