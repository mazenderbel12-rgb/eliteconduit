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
        Schema::create('paiements', function (Blueprint $table) {
            $table->uuid('Id_Paiement')->primary();
            $table->uuid('Id_Candidat')->index();
            $table->uuid('Id_Personnel')->index();
            $table->decimal('Montant', 10, 2);
            $table->date('Date_Paiement')->nullable();
            $table->string('Mode_Paiement', 50)->collation('utf8mb4_general_ci')->nullable();
            $table->string('Statut', 50)->collation('utf8mb4_general_ci')->nullable()->default('en_attente');

            $table->foreign('Id_Candidat', 'fk_paiements_candidats')
                ->references('Id_Candidat')
                ->on('candidats')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('Id_Personnel', 'fk_paiements_personnels')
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
        Schema::dropIfExists('paiements');
    }
};
