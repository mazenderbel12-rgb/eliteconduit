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
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->uuid('Id_Utilisateur')->primary();
            $table->string('Nom', 100)->collation('utf8mb4_general_ci');
            $table->string('Prenom', 100)->collation('utf8mb4_general_ci');
            $table->string('Email', 150)->collation('utf8mb4_general_ci');
            $table->string('Telephone', 20)->collation('utf8mb4_general_ci');
            $table->date('DateDeNaissance');
            $table->string('Login', 100)->collation('utf8mb4_general_ci');
            $table->string('MotDePasse', 255)->collation('utf8mb4_general_ci');
            $table->uuid('Id_Role')->index();

            $table->foreign('Id_Role', 'fk_utilisateurs_roles')
                ->references('Id_Role')
                ->on('roles')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
