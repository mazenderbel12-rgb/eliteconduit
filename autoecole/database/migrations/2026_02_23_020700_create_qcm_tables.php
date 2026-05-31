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
        Schema::create('qcmtests', function (Blueprint $table) {
            $table->uuid('Id_qcmtests')->primary();
            $table->string('Titre', 150)->collation('utf8mb4_general_ci');
            $table->text('Description')->collation('utf8mb4_general_ci')->nullable();
            $table->unsignedSmallInteger('DureeMinutes')->nullable();
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->uuid('Id_Question')->primary();
            $table->uuid('Id_qcmtests')->index();
            $table->text('QuestionText')->collation('utf8mb4_general_ci');
            $table->string('ImageQuestion', 255)->collation('utf8mb4_general_ci')->nullable();
            $table->string('TypeQuestion', 20)->collation('utf8mb4_general_ci')->default('unique');
            $table->unsignedSmallInteger('Ordre')->default(1);

            $table->foreign('Id_qcmtests', 'fk_qcm_questions_tests')
                ->references('Id_qcmtests')
                ->on('qcmtests')
                ->onDelete('cascade');
        });

        Schema::create('reponses', function (Blueprint $table) {
            $table->uuid('Id_Reponse')->primary();
            $table->uuid('Id_Question')->index();
            $table->string('TexteReponse', 255)->collation('utf8mb4_general_ci');
            $table->tinyInteger('EstCorrecte')->default(0);
            $table->unsignedSmallInteger('Ordre')->default(1);

            $table->foreign('Id_Question', 'fk_qcm_reponses_questions')
                ->references('Id_Question')
                ->on('questions')
                ->onDelete('cascade');
        });

        Schema::create('resultats', function (Blueprint $table) {
            $table->uuid('Id_Resultat')->primary();
            $table->uuid('Id_qcmtests')->index();
            $table->uuid('Id_Candidat')->index();
            $table->datetime('DateDebut')->nullable();
            $table->datetime('DateFin')->nullable();
            $table->decimal('Score', 5, 2)->nullable();
            $table->string('Statut', 20)->collation('utf8mb4_general_ci')->default('en_cours');

            $table->foreign('Id_qcmtests', 'fk_qcm_resultats_tests')
                ->references('Id_qcmtests')
                ->on('qcmtests')
                ->onDelete('cascade');

            $table->foreign('Id_Candidat', 'fk_qcm_passages_candidats')
                ->references('Id_Candidat')
                ->on('candidats')
                ->onDelete('cascade');
        });

        Schema::create('reponses_candidat', function (Blueprint $table) {
            $table->uuid('Id_Reponse_candidat')->primary();
            $table->uuid('Id_Resultat')->index();
            $table->uuid('Id_Question')->index();
            $table->uuid('Id_Reponse')->nullable()->index();

            $table->foreign('Id_Resultat', 'fk_qcm_rep_candidat_resultats')
                ->references('Id_Resultat')
                ->on('resultats')
                ->onDelete('cascade');

            $table->foreign('Id_Question', 'fk_qcm_rep_candidat_questions')
                ->references('Id_Question')
                ->on('questions')
                ->onDelete('cascade');

            $table->foreign('Id_Reponse', 'fk_qcm_rep_candidat_reponses')
                ->references('Id_Reponse')
                ->on('reponses')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reponses_candidat');
        Schema::dropIfExists('resultats');
        Schema::dropIfExists('reponses');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('qcmtests');
    }
};
