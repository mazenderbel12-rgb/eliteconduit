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
        Schema::create('payment_configs', function (Blueprint $table) {
            $table->id();
            $table->decimal('prix_heure_code', 10, 2)->default(0);
            $table->decimal('prix_heure_conduite_parking', 10, 2)->default(0);
            $table->decimal('prix_examen_code', 10, 2)->default(0);
            $table->decimal('prix_examen_conduite', 10, 2)->default(0);
            $table->decimal('prix_examen_parking', 10, 2)->default(0);
            $table->timestamps();
        });

        // Insert default row
        \Illuminate\Support\Facades\DB::table('payment_configs')->insert([
            'prix_heure_code' => 0,
            'prix_heure_conduite_parking' => 0,
            'prix_examen_code' => 0,
            'prix_examen_conduite' => 0,
            'prix_examen_parking' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_configs');
    }
};
