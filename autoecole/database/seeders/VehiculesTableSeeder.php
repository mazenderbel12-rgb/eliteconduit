<?php

namespace Database\Seeders;

use App\Models\Vehicule;
use Illuminate\Database\Seeder;

class VehiculesTableSeeder extends Seeder
{
    public function run(): void
    {
        $marques = ['Renault', 'Peugeot', 'Volkswagen', 'Dacia'];
        $modeles = ['Clio', '208', 'Golf', 'Sandero'];

        for ($i = 1; $i <= 10; $i++) {
            Vehicule::factory()->create([
                'Matricule' => "TU-2026-" . (100 + $i),
                'Marque' => $marques[$i % count($marques)],
                'Modele' => $modeles[$i % count($modeles)],
                'Disponibilite' => 1,
            ]);
        }
    }
}

