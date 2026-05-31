<?php

namespace Database\Seeders;

use App\Models\QcmTest;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class QuestionsTableSeeder extends Seeder
{
    public function run(): void
    {
        $test1 = QcmTest::query()->where('Titre', 'like', '%Niveau Facile%')->first();
        $test2 = QcmTest::query()->where('Titre', 'like', '%Niveau Moyen%')->first();
        $test3 = QcmTest::query()->where('Titre', 'like', '%Niveau Difficile%')->first();

        if (!$test1 || !$test2 || !$test3)
            return;

        $questionsLevel1 = [
            ['Que signifie un feu rouge fixe ?', 'https://leocare.eu/fr/wp-content/uploads/2025/10/feu-rouge.jpg'],
            ['Que devez-vous faire à un panneau STOP ?', 'https://storage.googleapis.com/theory-svc-production-media/media/de/2021-04-01/1.4.41-157.png'],
            ['Sur autoroute, la voie de gauche sert à quoi ?', 'https://cdn.motor1.com/images/mgl/q14VR/s3/circulation-autoroute.jpg'],
            ['La ceinture de sécurité est obligatoire pour qui ?', 'https://media.ouest-france.fr/v1/pictures/MjAyMjA3ODZiZjQxZmEwMTJkMWU5ZTk2MTMwZGMxOTA1MjA4YzM?width=1260&height=708&focuspoint=50%2C25&cropresize=1&client_id=bpeditorial&sign=a6d4217cdc56fd5fbf6721c9e91f336889fa81bcda69328b48ec1b8f4b9ff91f'],
            ['Quand utiliser les feux de croisement ?', 'https://www.permisdeconduire-online.be/uploads/theorie/rijbewijs-b/11/dimlicht.jpg'],
            ['Que signifie un panneau triangulaire à bord rouge ?', 'https://us.123rf.com/450wm/cherezoff/cherezoff1503/cherezoff150300960/38078917-panneau-routier-triangulaire-isol%C3%A9-sur-fond-blanc.jpg?ver=6'],
            ['À quoi sert la distance de sécurité ?', 'https://assets.matmut.fr//media/styles/800x460/public/2025-07/visuel-assurance-auto-conseils-comprendre-distances-arret-et-securite-en-voiture.webp?h=c673cd1c&itok=o3zpCfHQ'],
            ['Peut-on téléphoner en conduisant sans kit mains libres ?', 'https://cdn-s-www.leprogres.fr/images/EDCF59DA-9E20-463E-A2BC-76016A6831F7/NW_raw/photo-archives-julio-pelaez-1613150095.jpg'],
            ['Avant de dépasser, que faut-il vérifier ?', 'https://www.codepermis.net//upload/images/7hrynr7f.jpg'],
            ['Que signifie une ligne continue au sol ?', 'https://evs-strapi-images.s3.eu-west-3.amazonaws.com/medium_0062c_B_d5835be0c3.jpg'],
            ['Quand faut-il mettre le clignotant ?', 'https://media.ouest-france.fr/v1/pictures/MjAyMjEyMTgyYmM0NTYwYjU3YWI1NWFiNDg4MjJjMDFlZWM1ZDk?width=1260&height=708&focuspoint=50%2C25&cropresize=1&client_id=bpeditorial&sign=d6983bc819f3e888c1f631bf655a2b9173ce293db1a60b21425430ddc7f6b8b2'],
            ['Dans un rond-point, qui est prioritaire ?', 'https://leocare.eu/fr/wp-content/uploads/2025/03/rond-point-hollandaise.jpg'],
            ["Que faire à l'approche d'un passage piéton ?", 'https://transportsviables.org/medias/images/_1200x675_crop_center-center_none/passage_pieton_marche.png'],
            ['À quoi sert le rétroviseur intérieur ?', 'https://wordpress-content.vroomly.com/wp-content/uploads/2023/03/iStock-807318714.jpg'],
            ["Que faire en cas d'aquaplaning ?", 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR0DphB3Y7X7mBQAEZUlUHE3_ChtvoFipXtmA&s'],
            ['Quand utiliser les feux de détresse ?', 'https://wordpress-content.vroomly.com/wp-content/uploads/2023/03/iStock-657819832.jpg'],
            ['Peut-on stationner devant une sortie de garage ?', 'https://media.ouest-france.fr/v1/pictures/MjAyMzAzYmM4YWM1NTYyN2E0ZGUxZGVhNWI2OWQ3MWFiNWNmNzY?width=1260&height=708&focuspoint=62%2C51&cropresize=1&client_id=bpeditorial&sign=0b0d9376d847ff149e0031d701c20b4f3e10445feefb709071b3ef57737680a1'],
            ['Que signifie un panneau sens interdit ?', 'https://cdn.club-magazin.autodoc.de/uploads/sites/24/2025/09/tout-ce-que-vous-devez-savoir-sur-le-panneau-sens-interdit.jpg'],
            ['En ville, quelle est la vitesse maximale générale ?', 'https://www.actiroute.com/wp-content/uploads/2025/11/ville-route-voitures-vitesse.jpg'],
            ['Que faut-il faire avant de démarrer le véhicule ?', 'https://www.autodrome-drummond.com/wp-content/uploads/2024/10/demarrer-voiture-etapes-scaled.jpg'],
            ['Que faire si un véhicule prioritaire arrive ?', 'https://assets.prod.roole.fr/data/assets/vehicule_prioritaire_fd7fcec83f.png'],
            ['Peut-on franchir une ligne blanche continue pour dépasser ?', 'https://assets-cf.lepermislibre.fr/cdn.prod.website-files.com/67b6f3e8de1c57429a65096b/697720f1c9d9faa236d4f63b_67b6f3e8de1c57429a651620_679bc294157c047f81c66174_franchir-ligne-continue-exceptions.jpeg'],
            ['Quel comportement adopter sous la pluie ?', 'https://www.mma.fr/files/live/sites/mmafr/files/Zeroblabla/vignettes/mon-vehicule/Conduite_pluie897x505.jpg'],
            ['Que signifie un panneau de limitation de vitesse ?', 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/24/Panneau_B14_70_D903_Scientrier.jpg/250px-Panneau_B14_70_D903_Scientrier.jpg'],
            ['Pourquoi respecter les angles morts ?', 'https://maroctl.com/wp-content/uploads/2024/02/angle-mort-min.jpg'],
            ['Que faire avant de changer de voie ?', 'https://evs-strapi-images-prod.imgix.net/1316q_A_2a3fe06c78.jpg?w=3840&q=75'],
            ['Quand est-il interdit de dépasser ?', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTreR7cS39CCOGgINNAEDQFy8sGlh7TT8nQ7Q&s'],
            ['Que signifie un feu orange fixe ?', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR6RV9wetoy8wmYPY3V2IQU2LB2GL3nJ9sVrg&s'],
            ['Comment conduire dans un embouteillage ?', 'https://www.goodmecano.com/website/var/tmp/image-thumbnails/0/727/thumb__WBC_scale_by_width_430/conduire-prudemment-dans-les-bouchons.jpeg'],
            ['À quoi sert le frein moteur en descente ?', 'https://sf2.autojournal.fr/wp-content/uploads/autojournal/2025/10/bons-reflexes-descente-frein-moteur-que-faire-3.jpg'],
        ];

        $questionsLevelMoyen = [
            ["Un pneu sous-gonflé peut-il éclater ?", "https://cdn.pkwteile.de/uploads/info_section/article/509/1686832352_6793_d9fc2b9d72d8ce5a3b9c712a67f4f49d.jpeg"],
            ["La distance d'arrêt augmente-t-elle sur sol mouillé ?", "https://www.permisdeconduire-online.be/uploads/theorie/rijbewijs-b/13/snelheid-autosnelweg.jpg"],
            ["L'ABS permet-il de réduire la distance de freinage ?", "https://assets-cf.lepermislibre.fr/cdn.prod.website-files.com/67b6f3e8de1c57429a65096b/697720fff3e180ea64745f36_67b6f3e8de1c57429a651148_679bbcf83ceb45755a1391e8_57e1307c-1fbb-4220-8f35-4bdd247e99d1-large.jpeg"],
            ["Que faire si vous manquez votre sortie sur autoroute ?", "https://img.centrefrance.com/UEe5L_xW0KDzd-pHxw5MeghgBxwTgxJ5LuQRjte1Sa0/rs:fit:657:438:1:0/bG9jYWw6Ly8vMDAvMDAvMDQvMDAvNTUvMjAwMDAwNDAwNTU3NA.webp"],
            ["L'alcoolémie maximale autorisée pour un jeune conducteur est de :", "https://www.actiroute.com/wp-content/uploads/2024/03/test-alcool-homme.jpg"],
            ["Un triangle de présignalisation doit être placé à :", "https://www.drivecase.fr/conseils-prevention/wp-content/uploads/2021/07/emergency-sign-on-the-background-of-the-car-and-CWPNRJ9-min-min.jpg"],
            ["Peut-on dépasser par la droite si le véhicule devant tourne à gauche ?", "https://www.permisdeconduire-online.be/uploads/theorie/rijbewijs-am/14/links-afslaan.jpg"],
            ["Le gilet jaune doit être stocké :", "https://contents.mediadecathlon.com/p2395643/k$6a848f8490a6e4f491df411798e9f9ad/gilet-de-securite-haute-visibilite-velo-jaune-fluo.jpg"],
            ["Le temps de réaction moyen d'un conducteur sobre est de :", "https://cdn.prod.website-files.com/6864d666097819db1fc2600f/68d0f2d0fa52afea4b9a16a9_67ae1a768f6389ed69248ad4_65130112e90bc9056cf27bde_freinage-brusque-temps-reaction.jpeg"],
            ["En cas de pluie, quelle est la vitesse maximale sur autoroute en Tunisie ?", "https://www.assurance-prevention.fr/wp-content/uploads/2024/12/209-conduite-brouillard.jpg"],
            ["Le contrôle technique d'un véhicule neuf doit être fait au bout de :", "https://voitureboost.com/wp-content/uploads/2025/10/technicien-controle-technique-voiture-neuve.jpg"],
            ["Les feux de brouillard arrière sont interdits :", "https://images.surferseo.art/9d489408-c380-4e84-95cd-1c310304d531.jpeg"],
            ["Un chargement peut dépasser de l'arrière du véhicule de :", "https://media.20min.ch/7/image/2023/12/27/4c165f1b-57f6-41b6-aa67-e6e5a4b6ed9b.jpeg?s=52980bbb251b009edef070ad94316621"],
            ["Le constat amiable est obligatoire en cas d'accident ?", "https://assets.prod.roole.fr/data/assets/small_Constat_amiable_587a050009.jpg"],
            ["Le niveau d'huile se vérifie :", "https://russia.bardahl.fr/getmedia/69d91063-6475-46ce-beb0-8e2176998d54/Bardahl_Niveau_Huile.jpg;.aspx?ext=.jpg&width=993"],
            ["Un conducteur novice perd son permis s'il perd :", "https://images.prismic.io/dispofiimpots/f076b109e963fc78e675bc2974959195d4d5ebf6_permis_probatoire_214_148.jpg?auto=compress,format"],
            ["Le système Stop & Start permet de :", "https://www.largus.fr/images/styles/max_1300x1300/public/2024-11/bmw-bouton-start-stop-mk-bd.jpg?itok=ZYscvdtR"],
            ["Sur une route nationale en Tunisie, la vitesse est limitée à :", "https://www.largus.fr/images/styles/max_1300x1300/public/2023-02/calvados-route-mk-bd.jpg?itok=KzvDhCwf"],
            ["Le bridage moteur d'une voiture sans permis est de :", "https://gsanspermis.com/wp-content/uploads/2022/03/TABLETTE-GSP43-PAGE-52-1-1.jpg"],
            ["Sur une route étroite, une ligne de dissuasion permet de dépasser :", "https://cdn.club-magazin.autodoc.de/uploads/sites/24/2025/10/quest-ce-quune-ligne-de-dissuasion.jpg"],
            ["En cas de panne sur autoroute, j'utilise :", "https://www.femmeactuelle.fr/imgre/fit/~1~fac~2025~03~08~a2affe5b-774b-4278-932c-50c963d02af9.jpeg/600x600/focusPoint/1664%2C1075/je-suis-en-panne-sur-l-autoroute-qui-contacter-en-priorite.jpg"],
            ["L'aquaplaning est favorisé par :", "https://cdn8.futura-sciences.com/a1280/images/aquaplaning.jpeg"],
            ["Les pneus hiver sont obligatoires :", "https://resize.prod.femina.ladmedia.fr/rblr/652,438/img/var/2025-11/istock-2227068029.jpg"],
            ["Le témoin d'alerte rouge impose :", "https://img-4.linternaute.com/C7wxxPo-zG2zIdPAIovZxHwlWoE=/1500x/smart/31adfe6533ac48cc9d1b394ea98aeff5/ccmcms-linternaute/10653362.jpg"],
            ["Un enfant peut monter à l'avant dès l'âge de :", "https://www.codeenpoche.fr/static/73c2d1d7a36ae75823c94a7d514b6387/8cfe4/enfant_devant_voiture.jpg"],
            ["La consommation de carburant augmente si :", "https://www.championautoparts.com/fr-ca/Technical/Diagnostic-Center/DiagnosticCenter-Automotive/Significant-Decrease-in-Gas-Mileage/_jcr_content/header-hero.img.jpg/1490638653225.jpg"],
            ["Le permis B permet de conduire un camping-car jusqu'à :", "https://campingcarluxe.fr/blog/camping-car-de-luxe-avec-permis-B.jpg"],
            ["La nuit, avec des lunettes de soleil, la visibilité est :", "https://www.optical-center.fr/images/ocfr/20160325163701Lunettes-connect%C3%A9es-Valeo.png"],
            ["Un tunnel est une zone :", "https://www.eclatec.fr/wp-content/uploads/2024/07/iStock-845236004.jpg"],
            ["L'assurance au tiers est le minimum obligatoire ?", "https://www.assurecrut.fr/wp-content/uploads/2025/12/assurance-auto-54-540x300.jpg"],
        ];

        $questionsLevelDifficile = [
            ["Un délit de fuite peut entraîner une peine de prison de :", "https://aqhuilloouwfrqvxhfhd.supabase.co/storage/v1/object/public/article-images/articles/1771837288321-7bdqe1fu1.jpg"],
            ["La distance de freinage est multipliée par combien sur sol mouillé ?", "https://evs-strapi-images-prod.imgix.net/0118c_F_fdc7559fc7.jpg?w=3840&q=80&auto=format"],
            ["En cas d'accident de la circulation avec des blessés, je dois obligatoirement :", "https://www.lapresse.tn/wp-content/uploads/2026/04/accident.jpg"],
            ["Le retrait de points pour un grand excès de vitesse (> 50 km/h) est de :", "https://www.actiroute.com/wp-content/uploads/2025/09/compteur-vitesse-voiture.jpg"],
            ["En cas de brouillard épais, les feux de route sont-ils recommandés ?", "https://carlightvision.com/wp-content/uploads/Untitled-design-2024-03-12T133827.043.png"],
            ["Un pneu avec une profondeur de sculpture de 1 mm est-il légal ?", "https://sf2.autoplus.fr/wp-content/uploads/autoplus/2024/06/mf_3745049.jpg"],
            ["Le temps de réaction augmente-t-il avec la fatigue ?", "https://www.rouleraoule.fr/old/images/cms/1599079323fatigue%20volant.png"],
            ["Une infraction de classe 4 entraîne un retrait de combien de points ?", "https://www.sauvermonpermis.com/sites/default/files/styles/galerie/public/liste-bareme-infractions-code-de-la-route-sauvermonpermis.jpg?itok=sGaMCPBO"],
            ["Le taux d'alcoolémie maximum pour un conducteur confirmé est de :", "https://assets-cf.lepermislibre.fr/cdn.prod.website-files.com/67b6f3e8de1c57429a65096b/69a6ef63d6ad71236d986ead_69771ff5cfd02fa6213fe838_67b6f3e8de1c57429a651677_ethylotest-controle.jpeg"],
            ["Le non-respect d'un arrêt au panneau STOP est sanctionné de :", "https://media.ooreka.fr/public/image/gros-plan-panneau-stop2-main-12983277.jpg"],
            ["La circulation sur la bande d'arrêt d'urgence est passible de :", "https://static-content.rtbf.be/article/image/1248x702/5/b/e/dca3fb80bed00ce01e407920aea76870-1738165664.jpg"],
            ["Un refus de priorité à un piéton engagé coûte combien de points ?", "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQlSyJbbvYWLMJM8qRWEqKu4GjO3RyUllpnlA&s"],
            ["L'utilisation d'un détecteur de radar est sanctionnée par :", "https://lemagdelaconso.ouest-france.fr/images/dossiers/2025-04/detecteur-radar-135346.jpg"],
            ["Le stationnement dangereux entraîne-t-il un retrait de points ?", "https://www.actiroute.com/wp-content/uploads/2025/09/stationnement-genant-voiture.jpg"],
            ["Sur une chaussée mouillée (pluie), la distance de freinage est multipliée par :", "https://www.largus.fr/images/styles/max_1300x1300/public/2025-12/circulation-autoroute-pluie-2023-dd-001_9.jpg?itok=uRBEFLls"],
            ["La validité d'un contrôle technique pour un véhicule de plus de 4 ans est de :", "https://content.capcar.fr/f_auto,q_auto/production/gallery/le-controle-technique-pour-la-vente-de-vehicules-de-moins-de-4-ans"],
            ["Le port du casque homologué est-il obligatoire pour les motards ?", "https://medias.speedway.fr/img/contentpage/4924/casque-shoei-neotec-ii-bleu-mat-644c6.jpg"],
            ["Un excès de vitesse inférieur à 20 km/h en ville coûte :", "https://organisme.aaaep.fr/api/storage/app/public/content-aaaep/exces-de-vitesse-inferieur-20kmh-1-1-ec76e110-f387-48e1-a124-2a97521a6915.jpg"],
            ["Le franchissement d'une ligne continue entraîne un retrait de :", "https://www.permis-apoints.com/images/infraction-chevauchement-et-franchissement-d-une-ligne-continue-012037.jpg"],
            ["La distance de sécurité à 130 km/h correspond à environ :", "https://www.permisecole.com/wp-content/uploads/2018/05/distances-securite.jpg"],
            ["L'usage du klaxon en ville est autorisé seulement en cas de :", "https://static.actu.fr/uploads/2019/07/AdobeStock_162134809-1-960x640.jpeg"],
            ["Le taux d'alcoolémie limite pour un conducteur en période probatoire est de :", "https://www.actiroute.com/wp-content/uploads/2024/03/test-alcool-homme.jpg"],
            ["Le non-port de la ceinture de sécurité coûte :", "https://media.ouest-france.fr/v1/pictures/MjAyMjA3ODZiZjQxZmEwMTJkMWU5ZTk2MTMwZGMxOTA1MjA4YzM?width=1260&height=708&focuspoint=50%2C25&cropresize=1&client_id=bpeditorial&sign=a6d4217cdc56fd5fbf6721c9e91f336889fa81bcda69328b48ec1b8f4b9ff91f"],
            ["Un chargement ne doit pas dépasser à l'avant du véhicule :", "https://media.20min.ch/7/image/2023/12/27/4c165f1b-57f6-41b6-aa67-e6e5a4b6ed9b.jpeg?s=52980bbb251b009edef070ad94316621"],
            ["La vitesse maximale autorisée sur autoroute est de :", "https://www.codepermis.net/img/lecons/4_oaayz9fc.jpg"],
            ["L'ABS permet-il de garder le contrôle de la trajectoire ?", "https://upload.wikimedia.org/wikipedia/commons/thumb/a/a6/B05_Anti-lock_brake_system_malfunction.svg/1280px-B05_Anti-lock_brake_system_malfunction.svg.png"],
            ["Le témoin de pression d'huile moteur s'allume en :", "https://thumbs.dreamstime.com/b/ic%C3%B4ne-de-logo-tableau-bord-la-voiture-commande-moteur-d-huile-pictogramme-du-niveau-vecteur-signes-filtre-symbole-203573011.jpg"],
            ["Un accident corporel doit être signalé à :", "https://sante-pratique-paris.fr/wp-content/uploads/2019/08/rct-adobestock-195894847kzenon.jpeg"],
            ["Le temps de repos minimum pour un conducteur après 2h de route est de :", "https://www.fplusd.org/wp-content/uploads/2025/12/temps-de-conduite-et-repos-securite-routiere.png"],
            ["Le permis de conduire est un titre de circulation :", "https://cdnfr.africanmanager.com/wp-content/uploads/2021/02/categories-de-permis-de-conduire_5b2045c2090ab.jpeg"],
        ];

        $questions = [];

        foreach ($questionsLevel1 as $index => $data) {
            $questions[] = Question::factory()->make([
                'Id_Question' => (string) Str::uuid(),
                'Id_qcmtests' => $test1->Id_qcmtests,
                'QuestionText' => $data[0],
                'ImageQuestion' => $data[1],
                'Ordre' => $index + 1,
            ])->toArray();
        }

        foreach ($questionsLevelMoyen as $index => $data) {
            $questions[] = Question::factory()->make([
                'Id_Question' => (string) Str::uuid(),
                'Id_qcmtests' => $test2->Id_qcmtests,
                'QuestionText' => $data[0],
                'ImageQuestion' => $data[1],
                'Ordre' => $index + 1,
            ])->toArray();
        }

        foreach ($questionsLevelDifficile as $index => $data) {
            $questions[] = Question::factory()->make([
                'Id_Question' => (string) Str::uuid(),
                'Id_qcmtests' => $test3->Id_qcmtests,
                'QuestionText' => $data[0],
                'ImageQuestion' => $data[1],
                'Ordre' => $index + 1,
            ])->toArray();
        }

        Question::query()->insert($questions);
    }
}
