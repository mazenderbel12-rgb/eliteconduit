<?php

namespace Database\Seeders;

use App\Models\Personnel;
use App\Models\Role;
use App\Models\User;
use App\Models\Vehicule;
use Illuminate\Database\Seeder;

class PersonnelsTableSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::query()->whereIn('NomRole', ['personnel code', 'moniteur', 'administrateur', 'admin'])->pluck('Id_Role', 'NomRole');
        
        $users = User::query()->whereIn('Id_Role', $roles->values())->orderBy('Id_Role')->get();
        $vehicules = Vehicule::all();
        $vehiculeIndex = 0;

        $personnelIds = [
            '019dcf31-f69d-70b0-9f7a-698f2de089f2', '019dcf31-f69b-70e3-a25f-03389eb416ae', '019dcf31-f6a1-7173-8a1b-f4380de9cdf7',
            '019dcf31-f696-737a-bf31-9f9518ec31a2', '019dcf31-f699-736b-a65e-84cbf1960635', '019dcf31-f69f-72e6-96cc-21a472a94052',
            '019dcf31-f698-725f-b0ec-6b8ae4f80c05', '019dcf31-f692-71dd-ba05-4946205e293f', '019dcf31-f694-73b5-86ec-c291a2eacf70'
        ];

        foreach ($users as $index => $user) {
            if ($index >= count($personnelIds)) break;
            
            $roleName = $roles->search($user->Id_Role);
            $vehiculeId = null;

            if (($roleName === 'moniteur' || $roleName === 'administrateur' || $roleName === 'admin') && $vehiculeIndex < $vehicules->count()) {
                $vehiculeId = $vehicules[$vehiculeIndex]->Id_Vehicule;
                $vehiculeIndex++;
            }

            Personnel::updateOrCreate(
                ['Id_Personnel' => $personnelIds[$index]],
                [
                    'Id_Utilisateur' => $user->Id_Utilisateur,
                    'Fonction' => $roleName,
                    'Id_Vehicule' => $vehiculeId,
                ]
            );
        }
    }
}

