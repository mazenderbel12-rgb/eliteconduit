<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UtilisateursTableSeeder extends Seeder
{
    public function run(): void
    {
        $adminRoleId = Role::query()->where('NomRole', 'administrateur')->value('Id_Role');
        $candidatRoleId = Role::query()->where('NomRole', 'candidat')->value('Id_Role');
        $personnelCodeRoleId = Role::query()->where('NomRole', 'personnel code')->value('Id_Role');
        $moniteurRoleId = Role::query()->where('NomRole', 'moniteur')->value('Id_Role');

        User::factory()->create([
            'Nom' => 'Admin1',
            'Prenom' => 'Boss1',
            'Email' => 'mazenderbel12@gmail.com',
            'Telephone' => '20000001',
            'DateDeNaissance' => '1980-01-01',
            'Login' => 'admin1',
            'MotDePasse' => Hash::make('password'),
            'Id_Role' => $adminRoleId,
        ]);

        for ($i = 1; $i <= 5; $i++) {
            User::factory()->create([
                'Nom' => "Moniteur$i",
                'Prenom' => "Mon$i",
                'Email' => "moniteur$i@autoecole.test",
                'Telephone' => '2300000' . $i,
                'DateDeNaissance' => '1985-01-0' . $i,
                'Login' => "moniteur$i",
                'MotDePasse' => Hash::make('password'),
                'Id_Role' => $moniteurRoleId,
            ]);
        }

        for ($i = 1; $i <= 3; $i++) {
            User::factory()->create([
                'Nom' => "Personnel$i",
                'Prenom' => "Agent$i",
                'Email' => "personnel$i@autoecole.test",
                'Telephone' => '2400000' . $i,
                'DateDeNaissance' => '1990-01-0' . $i,
                'Login' => "personnel$i",
                'MotDePasse' => Hash::make('password'),
                'Id_Role' => $personnelCodeRoleId,
            ]);
        }

        $candidateUserIds = [
            '019dcf31-e7ce-7390-beba-b58a294136a2',
            '019dcf31-e89d-71d0-8102-601f9206f281',
            '019dcf31-e969-729e-9169-4c01caad3365',
            '019dcf31-ea31-7228-9af2-9ed9abc85125',
            '019dcf31-eaf7-703b-836d-7e33aea60d2a',
            '019dcf31-ebbd-73ea-a7b6-eaebe0782b39',
            '019dcf31-ec80-70d1-81e2-0a86098fec1c',
            '019dcf31-ed47-71e0-9617-9532283b7407',
            '019dcf31-ee12-7330-baaa-b53faba4ffcd',
            '019dcf31-eed5-73f9-8a1e-283c93bb9990',
            '019dcf31-ef99-7145-aae9-3b34b4f622f8',
            '019dcf31-f05b-72c7-b268-0bd15e3749cd',
            '019dcf31-f11d-722c-901d-cad6e0e5d60c',
            '019dcf31-f1e0-7187-b954-442bc2692ff9',
            '019dcf31-f2a2-734f-9fcf-4f52c7400dc1',
            '019dcf31-f364-73bd-880b-8cfab96ca0b3',
            '019dcf31-f427-7092-8061-06e56a7102b7',
            '019dcf31-f4ea-716a-b1df-60549c08213b',
            '019dcf31-f5b0-7037-b9ab-9b29dcbd0cba',
            '019dcf31-f673-73e4-9323-3f31776a0438',
        ];

        foreach ($candidateUserIds as $i => $id) {
            $num = $i + 1;
            User::updateOrCreate(
                ['Id_Utilisateur' => $id],
                [
                    'Nom' => "Candidat$num",
                    'Prenom' => "Test$num",
                    'Email' => "candidat$num@autoecole.test",
                    'Telephone' => '250000' . sprintf('%02d', $num),
                    'DateDeNaissance' => '2000-01-' . sprintf('%02d', $num % 28 + 1),
                    'Login' => "candidat$num",
                    'MotDePasse' => Hash::make('password'),
                    'Id_Role' => $candidatRoleId,
                ]
            );
        }
    }
}

