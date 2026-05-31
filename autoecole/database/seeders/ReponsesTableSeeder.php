<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Reponse;
use App\Models\QcmTest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ReponsesTableSeeder extends Seeder
{
    public function run(): void
    {
        $choices = [
            ["S'arrêter avant la ligne", "Accélérer pour passer vite", "Klaxonner et continuer"],
            ["S'arrêter complètement puis repartir si voie libre", "Ralentir seulement et passer", "Passer si personne ne regarde"],
            ["Dépasser après vérification puis revenir à droite", "Rouler en permanence à gauche", "Freiner sans raison"],
            ["Tous les occupants du véhicule", "Seulement le conducteur", "Seulement les passagers avant"],
            ["La nuit et quand la visibilité baisse", "Seulement en plein soleil", "Jamais en ville"],
            ["Un danger possible", "Une obligation", "Une interdiction absolue"],
            ["Avoir le temps de freiner sans collision", "Rouler plus vite derrière", "Coller le véhicule devant"],
            ["Non, c'est interdit", "Oui, sans aucune condition", "Oui, à chaque feu rouge"],
            ["La visibilité, la signalisation et les angles morts", "Rien, il suffit d'accélérer", "Seulement le clignotant"],
            ["Dépassement interdit", "Stationnement obligatoire", "Voie réservée bus"],
            ["Avant toute manœuvre", "Seulement après la manœuvre", "Seulement la nuit"],
            ["Les véhicules déjà engagés dans le rond-point", "Le véhicule qui arrive le plus vite", "Les motos seulement"],
            ["Ralentir et céder le passage si besoin", "Passer sans regarder", "S'arrêter sur le passage"],
            ["Surveiller ce qui se passe derrière", "Regarder les passagers", "Vérifier le niveau carburant"],
            ["Relâcher l'accélérateur et garder la trajectoire", "Freiner fort brutalement", "Tourner brusquement le volant"],
            ["Pour signaler un danger ou un arrêt d'urgence", "Pour dire merci", "Pour dépasser plus vite"],
            ["Non, c'est interdit", "Oui, toujours", "Oui, si 2 minutes"],
            ["Interdiction d'entrer dans cette voie", "Parking gratuit", "Rue à sens unique dans votre sens"],
            ["50 km/h sauf indication contraire", "90 km/h dans toutes les rues", "30 km/h sur toute route"],
            ["Régler le siège, les rétros et attacher la ceinture", "Démarrer directement", "Vérifier uniquement les essuie-glaces"],
            ["Faciliter son passage en se rangeant", "Bloquer la voie", "Le suivre pour aller plus vite"],
            ["Non, sauf cas exceptionnel autorisé", "Oui, si on est pressé", "Oui, quand il pleut"],
            ["Augmenter la distance de sécurité", "Rouler à la même vitesse qu'à sec", "Freiner très tard"],
            ["Ne pas dépasser la vitesse indiquée", "Atteindre cette vitesse minimum", "Rouler toujours 10 km/h au-dessus"],
            ["Vérifier qu'aucun usager ne se trouve non visible", "Changer de voie sans contrôle", "Compter seulement sur les capteurs"],
            ["Rétro, angle mort, clignotant puis manœuvre", "Tourner le volant directement", "Freiner puis tourner sans contrôle"],
            ["Dans un virage ou sans visibilité", "Sur route droite dégagée", "Quand la ligne est continue"],
            ["S'arrêter si possible, sinon passer avec prudence", "Accélérer systématiquement", "Toujours reculer"],
            ["Rester calme et garder les distances", "Klaxonner et coller le véhicule devant", "Changer de voie sans contrôle"],
            ["Limiter l'usage des freins et mieux contrôler la vitesse", "Couper le moteur", "Passer au point mort"],

            // Nouvelles réponses pour Niveau Moyen
            ["Oui, c'est possible", "Non, jamais", "Uniquement s'il est neuf"],
            ["Oui, elle peut doubler", "Non, elle reste la même", "Elle diminue avec le poids"],
            ["Non, il évite le blocage des roues", "Oui, il réduit la distance de 50%", "Uniquement sur le verglas"],
            ["Je continue jusqu'à la suivante", "Je m'arrête sur la bande d'arrêt", "Je fais demi-tour"],
            ["0,5 g/l de sang", "0,2 g/l de sang", "0,8 g/l de sang"],
            ["30 mètres minimum", "5 mètres maximum", "Juste derrière la voiture"],
            ["Oui, c'est permis", "Non, c'est strictement interdit", "Uniquement en ville"],
            ["Dans l'habitacle (à portée de main)", "Dans le coffre", "Sous le capot moteur"],
            ["Environ 1 seconde", "Environ 3 secondes", "Zéro, c'est instantané"],
            ["90 km/h", "110 km/h", "50 km/h"],
            ["4 ans", "2 ans", "6 mois"],
            ["En cas de forte pluie", "En cas de brouillard", "En cas de neige"],
            ["3 mètres", "1 mètre", "5 mètres"],
            ["Non, sauf s'il y a des blessés", "Oui, systématiquement", "Seulement si la police vient"],
            ["À froid, sur terrain plat", "Moteur tournant", "Juste après avoir roulé"],
            ["6 points", "12 points", "2 points"],
            ["Réduire la pollution et la consommation", "Augmenter la puissance moteur", "Recharger la batterie plus vite"],
            ["90 km/h", "80 km/h", "70 km/h"],
            ["45 km/h", "90 km/h", "25 km/h"],
            ["Uniquement les véhicules lents", "Tous les véhicules", "Seulement les camions"],
            ["La borne d'appel d'urgence", "Mon téléphone portable uniquement", "Le klaxon"],
            ["L'usure des pneus", "La climatisation", "La radio"],
            ["Dans certaines zones montagneuses (Loi Montagne)", "Partout en Tunisie toute l'année", "Seulement quand il gèle"],
            ["Un arrêt immédiat", "Un simple contrôle prochainement", "Un manque de carburant"],
            ["10 ans", "5 ans", "15 ans"],
            ["La galerie est chargée", "On roule vitres fermées", "On utilise le régulateur de vitesse"],
            ["3,5 tonnes", "5 tonnes", "2 tonnes"],
            ["Très réduite et dangereuse", "Meilleure contre l'éblouissement", "Identique au jour"],
            ["À risque élevé (visibilité, espace réduit)", "Sans danger particulier", "De stationnement autorisé"],
            ["Oui, c'est le minimum légal", "Non, c'est l'assurance tous risques", "C'est une option facultative"],

            // Réponses Niveau Difficile
            ["Jusqu'à 6 mois de prison et 500 DT d'amende", "Une simple amende de 60 DT", "Un rappel à la loi"],
            ["Par 2 (doublée)", "Par 1,5", "Elle ne change pas"],
            ["Alerter la police ou la garde nationale", "Remplir uniquement un constat amiable", "Continuer ma route si ce n'est pas grave"],
            ["6 points et 120 DT d'amende", "2 points et 60 DT d'amende", "Aucun retrait de points"],
            ["Non, ils créent un mur blanc éblouissant", "Oui, pour mieux voir au loin", "Seulement si on est seul"],
            ["Non, le minimum légal est de 1,6 mm", "Oui, tant qu'on voit les sculptures", "Seulement en été"],
            ["Oui, de manière significative", "Non, le corps s'adapte", "Uniquement la nuit"],
            ["4 points", "2 points", "6 points"],
            ["0,5 g/l de sang", "0,2 g/l de sang", "0,8 g/l de sang"],
            ["4 points et 100 DT d'amende", "2 points et 35 DT d'amende", "Uniquement une amende"],
            ["120 DT d'amende et 3 points", "60 DT d'amende", "Suspension de permis immédiate"],
            ["6 points et 200 DT d'amende", "4 points", "Un simple avertissement"],
            ["Confiscation du véhicule et 500 DT d'amende", "60 DT d'amende", "Interdiction de rouler la nuit"],
            ["Oui, 3 points", "Non, c'est juste une amende", "Seulement si c'est abusif"],
            ["Par 2", "Par 10", "Par 5"],
            ["2 ans", "10 ans", "À vie"],
            ["Oui, obligatoire pour le conducteur et le passager", "Non, c'est facultatif hors agglomération", "Uniquement pour les grosses cylindrées"],
            ["60 DT d'amende et 1 point", "35 DT d'amende", "4 points"],
            ["3 points", "1 point", "6 points"],
            ["72 mètres", "50 mètres", "100 mètres"],
            ["Danger imminent ou pour avertir", "Saluer un ami", "Exprimer son mécontentement"],
            ["0,2 g/l de sang", "0,5 g/l de sang", "0,0 g/l"],
            ["3 points et 120 DT d'amende", "Aucun point, juste amende", "Suspension immédiate"],
            ["0 mètre (interdit)", "1 mètre", "50 cm"],
            ["110 km/h", "90 km/h", "80 km/h"],
            ["Oui, il évite le blocage des roues", "Non, il freine plus fort", "Uniquement sur sol sec"],
            ["Rouge", "Orange", "Vert"],
            ["La police ou la gendarmerie", "Son assurance uniquement", "Personne si c'est léger"],
            ["15 à 20 minutes", "5 minutes", "1 heure"],
            ["Permanent mais soumis à conditions", "Provisoire", "Achetable"],
        ];

        // Récupérer les IDs des tests dans le bon ordre pour correspondre au tableau $choices
        $testFacile = QcmTest::query()->where('Titre', 'like', '%Facile%')->first();
        $testMoyen = QcmTest::query()->where('Titre', 'like', '%Moyen%')->first();
        $testDifficile = QcmTest::query()->where('Titre', 'like', '%Difficile%')->first();

        $questionIds = collect();
        if ($testFacile) {
            $questionIds = $questionIds->concat(Question::where('Id_qcmtests', $testFacile->Id_qcmtests)->orderBy('Ordre')->pluck('Id_Question'));
        }
        if ($testMoyen) {
            $questionIds = $questionIds->concat(Question::where('Id_qcmtests', $testMoyen->Id_qcmtests)->orderBy('Ordre')->pluck('Id_Question'));
        }
        if ($testDifficile) {
            $questionIds = $questionIds->concat(Question::where('Id_qcmtests', $testDifficile->Id_qcmtests)->orderBy('Ordre')->pluck('Id_Question'));
        }
        $reponses = [];

        for ($i = 0; $i < $questionIds->count(); $i++) {
            $questionId = $questionIds[$i];
            $choiceIndex = $i % count($choices);

            // Préparer les options avec leur statut de correction
            // L'index 0 du tableau de départ est toujours la bonne réponse
            $options = [
                ['text' => $choices[$choiceIndex][0], 'correct' => 1],
                ['text' => $choices[$choiceIndex][1], 'correct' => 0],
                ['text' => $choices[$choiceIndex][2], 'correct' => 0],
            ];

            // Mélanger les options pour que la bonne réponse ne soit pas toujours en premier
            shuffle($options);

            foreach ($options as $idx => $option) {
                $reponses[] = Reponse::factory()->make([
                    'Id_Reponse' => (string) Str::uuid(),
                    'Id_Question' => $questionId,
                    'TexteReponse' => $option['text'],
                    'EstCorrecte' => $option['correct'],
                    'Ordre' => $idx + 1,
                ])->toArray();
            }
        }

        Reponse::query()->insert($reponses);
    }
}
