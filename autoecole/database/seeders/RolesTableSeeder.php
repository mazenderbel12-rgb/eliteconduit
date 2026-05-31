<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{
    public function run(): void
    {
        Role::factory()->create(['NomRole' => 'administrateur']);
        Role::factory()->create(['NomRole' => 'candidat']);
        Role::factory()->create(['NomRole' => 'personnel code']);
        Role::factory()->create(['NomRole' => 'moniteur']);
    }
}
