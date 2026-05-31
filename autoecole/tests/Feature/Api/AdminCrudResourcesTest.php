<?php

namespace Tests\Feature\Api;

use App\Models\QcmTest;
use App\Models\Question;
use App\Models\Reponse;
use App\Models\Resultat;
use App\Models\Vehicule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Support\BuildsActors;
use Tests\TestCase;

class AdminCrudResourcesTest extends TestCase
{
    use RefreshDatabase;
    use BuildsActors;

    public function test_admin_can_manage_admin_resources(): void
    {
        [$adminUser] = $this->createPersonnelActor('administrateur', 'administrateur');
        Sanctum::actingAs($adminUser);

        $this->getJson('/api/roles')->assertOk();
        $this->getJson('/api/utilisateurs')->assertOk();
        $this->getJson('/api/personnels')->assertOk();

        $vehicule = $this->postJson('/api/vehicules', [
            'Matricule' => '123TU9999',
            'Marque' => 'Peugeot',
            'Modele' => '208',
            'Disponibilite' => 1,
        ]);
        $vehicule->assertStatus(201);
    }

    public function test_admin_can_use_qcm_resources_end_to_end(): void
    {
        [$adminUser] = $this->createPersonnelActor('administrateur', 'administrateur');
        [$candidatUser, $candidat] = $this->createCandidatActor();
        Sanctum::actingAs($adminUser);

        $qcm = $this->postJson('/api/qcm-tests', [
            'Titre' => 'QCM Test',
            'Description' => 'Desc',
            'DureeMinutes' => 20,
        ])->assertStatus(201);
        $qcmId = $qcm->json('Id_qcmtests');

        $question = $this->postJson('/api/questions', [
            'Id_qcmtests' => $qcmId,
            'QuestionText' => 'Question?',
            'TypeQuestion' => 'unique',
            'Ordre' => 1,
        ])->assertStatus(201);
        $questionId = $question->json('Id_Question');

        $reponse = $this->postJson('/api/reponses', [
            'Id_Question' => $questionId,
            'TexteReponse' => 'Reponse A',
            'EstCorrecte' => 1,
            'Ordre' => 1,
        ])->assertStatus(201);
        $reponseId = $reponse->json('Id_Reponse');

        $resultat = $this->postJson('/api/resultats', [
            'Id_qcmtests' => $qcmId,
            'Id_Candidat' => $candidat->Id_Candidat,
            'Score' => 25,
            'Statut' => 'termine',
        ])->assertStatus(201);
        $resultatId = $resultat->json('Id_Resultat');

        $this->postJson('/api/reponses-candidat', [
            'Id_Resultat' => $resultatId,
            'Id_Question' => $questionId,
            'Id_Reponse' => $reponseId,
        ])->assertStatus(201);
    }
}

