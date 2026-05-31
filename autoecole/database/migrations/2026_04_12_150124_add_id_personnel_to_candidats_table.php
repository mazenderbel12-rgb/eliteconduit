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
        Schema::table('candidats', function (Blueprint $table) {
            $table->uuid('Id_Personnel')->nullable()->after('Niveau')->index();

            $table->foreign('Id_Personnel', 'fk_candidats_personnels')
                ->references('Id_Personnel')
                ->on('personnels')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('candidats', function (Blueprint $table) {
            $table->dropForeign('fk_candidats_personnels');
            $table->dropColumn('Id_Personnel');
        });
    }
};
