<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesTableSeeder::class,
            UtilisateursTableSeeder::class,
            VehiculesTableSeeder::class,
            PersonnelsTableSeeder::class,
            CandidatsTableSeeder::class,
            SeancesTableSeeder::class,
            ExamensTableSeeder::class,
            PaiementsTableSeeder::class,
            QcmTestsTableSeeder::class,
            QuestionsTableSeeder::class,
            ReponsesTableSeeder::class,
            ResultatsTableSeeder::class,
            ReponsesCandidatTableSeeder::class,
            MessagesTableSeeder::class,
            NotificationsTableSeeder::class,
        ]);
    }
}
