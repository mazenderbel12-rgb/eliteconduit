<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RefreshQcmSeeder extends Seeder
{
    public function run(): void
    {
        // Désactiver les contraintes de clés étrangères pour pouvoir tronquer les tables
        Schema::disableForeignKeyConstraints();

        // Vider les tables dans le bon ordre (dépendances d'abord)
        DB::table('reponses_candidat')->truncate();
        DB::table('resultats')->truncate();
        DB::table('reponses')->truncate();
        DB::table('questions')->truncate();
        DB::table('qcmtests')->truncate();

        // Réactiver les contraintes
        Schema::enableForeignKeyConstraints();

        // Ré-exécuter les seeders concernés dans l'ordre
        $this->call([
            QcmTestsTableSeeder::class,
            QuestionsTableSeeder::class,
            ReponsesTableSeeder::class,
        ]);

        $this->command->info('Les tables QCM (Tests, Questions, Réponses) ont été réinitialisées avec succès !');
    }
}
