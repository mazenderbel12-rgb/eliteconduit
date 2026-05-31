<?php

namespace App\Services;

use App\Models\Candidat;
use App\Models\Examen;
use App\Models\Seance;
use Carbon\Carbon;

class CandidatProgressionService
{
    public function sync(string $candidatId): void
    {
        $candidat = Candidat::query()->find($candidatId);
        if (!$candidat) {
            return;
        }

        $heures = [
            'code' => 0,
            'conduite' => 0,
            'parking' => 0,
        ];

        $seances = Seance::query()
            ->where('Id_Candidat', $candidatId)
            ->where('Statut', 'termine')
            ->get(['TypeSeance', 'Duree']);

        foreach ($seances as $seance) {
            $type = $this->normalizeType($seance->TypeSeance);
            if (!$type) {
                continue;
            }

            $heures[$type] += $this->extractHours($seance->Duree);
        }

        $state = $this->computeExamState($candidatId);
        $validations = $state['validations'];

        $permis = $validations['code'] && $validations['conduite'] && $validations['parking'];

        // Calcul automatique du Niveau
        $niveau = 'nouveau';
        if ($validations['parking']) {
            $niveau = 'avance';
        } elseif ($validations['conduite']) {
            $niveau = 'intermédiaire';
        } elseif ($validations['code']) {
            $niveau = 'débutant';
        }

        $candidat->update([
            'HeureCode' => (string) min(99, $heures['code']),
            'HeureConduite' => (string) min(99, $heures['conduite']),
            'HeureParking' => (string) min(99, $heures['parking']),
            'CodeValide' => $validations['code'] ? 1 : 0,
            'ConduiteValide' => $validations['conduite'] ? 1 : 0,
            'ParkingValide' => $validations['parking'] ? 1 : 0,
            'Permis' => $permis ? 1 : 0,
            'Niveau' => $niveau,
        ]);
    }


    public function canSubmitExam(string $candidatId, string $typeExamen, ?string $ignoreExamId = null): array
    {
        $type = $this->normalizeType($typeExamen);
        if (!$type) {
            return ['allowed' => false, 'message' => 'TypeExamen invalide. Utiliser: code, conduite, parking.'];
        }

        $state = $this->computeExamState($candidatId, $ignoreExamId);
        $validations = $state['validations'];

        if ($type === 'conduite' && !$validations['code']) {
            return ['allowed' => false, 'message' => 'Le candidat doit d\'abord valider le code.'];
        }

        if ($type === 'parking' && !$validations['code']) {
            return ['allowed' => false, 'message' => 'Le code n\'est pas valide.'];
        }

        if ($type === 'parking' && !$validations['conduite']) {
            return ['allowed' => false, 'message' => 'Le candidat doit valider la conduite avant le parking.'];
        }

        return ['allowed' => true, 'message' => null];
    }

    public function canSubmitSeance(string $candidatId, string $typeSeance): array
    {
        $type = $this->normalizeType($typeSeance);
        if (!$type) {
            return ['allowed' => false, 'message' => 'TypeSeance invalide. Utiliser: code, conduite, parking.'];
        }

        if ($type === 'code') {
            return ['allowed' => true, 'message' => null];
        }

        $state = $this->computeExamState($candidatId);
        $validations = $state['validations'];

        if ($type === 'conduite' && !$validations['code']) {
            return ['allowed' => false, 'message' => 'Impossible de planifier conduite avant validation du code.'];
        }

        if ($type === 'parking' && !$validations['code']) {
            return ['allowed' => false, 'message' => 'Le code n\'est pas valide (expire ou non valide).'];
        }

        if ($type === 'parking' && !$validations['conduite']) {
            return ['allowed' => false, 'message' => 'Impossible de planifier parking avant validation conduite.'];
        }

        return ['allowed' => true, 'message' => null];
    }

    private function extractHours(?string $duree): int
    {
        if (!$duree) {
            return 1;
        }

        if (preg_match('/(\d+(?:[.,]\d+)?)/', $duree, $matches)) {
            $value = (float) str_replace(',', '.', $matches[1]);
            $hours = (int) round($value);

            return max(1, $hours);
        }

        return 1;
    }

    private function normalizeType(?string $type): ?string
    {
        $normalized = mb_strtolower(trim((string) $type));

        return match ($normalized) {
            'code' => 'code',
            'conduite' => 'conduite',
            'parking' => 'parking',
            default => null,
        };
    }

    private function normalizeResult(?string $result): ?bool
    {
        $normalized = mb_strtolower(trim((string) $result));
        $normalized = str_replace(
            ['é', 'è', 'ê', 'ë', 'à', 'â', 'î', 'ï', 'ô', 'ù', 'û', 'ü', 'ç', '_', '-'],
            ['e', 'e', 'e', 'e', 'a', 'a', 'i', 'i', 'o', 'u', 'u', 'u', 'c', ' ', ' '],
            $normalized
        );
        $normalized = preg_replace('/\s+/', ' ', $normalized ?? '') ?? '';

        return match ($normalized) {
            'reussi', 'reussie', 'reussite', 'valide', 'validee' => true,
            'echec', 'echoue', 'non valide', 'non validee' => false,
            default => null,
        };
    }

    private function computeExamState(string $candidatId, ?string $ignoreExamId = null): array
    {
        $validations = [
            'code' => false,
            'conduite' => false,
            'parking' => false,
        ];
        $hasSuccess = [
            'code' => false,
            'conduite' => false,
            'parking' => false,
        ];

        $codeValidatedAt = null;
        $conduiteFailCountSinceCode = 0;
        $parkingFailCountSinceConduite = 0;

        $examensQuery = Examen::query()
            ->where('Id_Candidat', $candidatId)
            ->orderBy('DateExamen')
            ->orderBy('HeureExamen')
            ->orderBy('Id_Examen');

        if ($ignoreExamId) {
            $examensQuery->where('Id_Examen', '!=', $ignoreExamId);
        }

        $examens = $examensQuery->get(['Id_Examen', 'DateExamen', 'HeureExamen', 'TypeExamen', 'Resultat']);

        foreach ($examens as $examen) {
            $type = $this->normalizeType($examen->TypeExamen);
            $result = $this->normalizeResult($examen->Resultat);
            if (!$type || $result === null) {
                continue;
            }
            if ($result === true) {
                $hasSuccess[$type] = true;
            }

            if ($type === 'code') {
                if ($result) {
                    $validations['code'] = true;
                    $validations['conduite'] = false;
                    $validations['parking'] = false;
                    $conduiteFailCountSinceCode = 0;
                    $parkingFailCountSinceConduite = 0;
                    $codeValidatedAt = $this->extractExamDateTime($examen);
                } else {
                    $validations['code'] = false;
                    $validations['conduite'] = false;
                    $validations['parking'] = false;
                    $conduiteFailCountSinceCode = 0;
                    $parkingFailCountSinceConduite = 0;
                    $codeValidatedAt = null;
                }

                continue;
            }

            $codeIsValidNow = $this->isCodeStillValid($codeValidatedAt);
            if (!$validations['code'] || !$codeIsValidNow) {
                $validations['code'] = false;
                $validations['conduite'] = false;
                $validations['parking'] = false;
                continue;
            }

            if ($type === 'conduite') {
                if ($result) {
                    $validations['conduite'] = true;
                    $validations['parking'] = false;
                    $conduiteFailCountSinceCode = 0;
                    $parkingFailCountSinceConduite = 0;
                } else {
                    $validations['conduite'] = false;
                    $validations['parking'] = false;
                    $conduiteFailCountSinceCode++;

                    if ($conduiteFailCountSinceCode >= 5) {
                        $validations['code'] = false;
                        $conduiteFailCountSinceCode = 0;
                        $parkingFailCountSinceConduite = 0;
                        $codeValidatedAt = null;
                    }
                }

                continue;
            }

            if (!$validations['conduite']) {
                $validations['parking'] = false;
                continue;
            }

            if ($result) {
                $validations['parking'] = true;
                $parkingFailCountSinceConduite = 0;
            } else {
                $validations['parking'] = false;
                $parkingFailCountSinceConduite++;

                if ($parkingFailCountSinceConduite >= 2) {
                    $validations['conduite'] = false;
                    $parkingFailCountSinceConduite = 0;
                }
            }
        }

        if ($hasSuccess['code'] || $hasSuccess['conduite'] || $hasSuccess['parking']) {
            $validations['code'] = $hasSuccess['code'];
            $validations['conduite'] = $hasSuccess['conduite'];
            $validations['parking'] = $hasSuccess['parking'];
            return [
                'validations' => $validations,
            ];
        }

        if (!$this->isCodeStillValid($codeValidatedAt)) {
            $validations['code'] = false;
            $validations['conduite'] = false;
            $validations['parking'] = false;
        }

        return [
            'validations' => $validations,
        ];
    }

    private function computeHoursByType(string $candidatId): array
    {
        $hours = [
            'code' => 0,
            'conduite' => 0,
            'parking' => 0,
        ];

        $seances = Seance::query()
            ->where('Id_Candidat', $candidatId)
            ->where('Statut', 'termine')
            ->get(['TypeSeance', 'Duree']);

        foreach ($seances as $seance) {
            $type = $this->normalizeType($seance->TypeSeance);
            if (!$type) {
                continue;
            }

            $hours[$type] += $this->extractHours($seance->Duree);
        }

        return $hours;
    }

    private function extractExamDateTime(Examen $examen): Carbon
    {
        $date = $examen->DateExamen
            ? Carbon::parse((string) $examen->DateExamen)->toDateString()
            : now()->toDateString();
        $time = $examen->HeureExamen
            ? Carbon::parse((string) $examen->HeureExamen)->format('H:i:s')
            : '00:00:00';

        return Carbon::parse($date . ' ' . $time);
    }

    private function isCodeStillValid(?Carbon $codeValidatedAt): bool
    {
        if (!$codeValidatedAt) {
            return false;
        }

        return $codeValidatedAt->copy()->addMonths(15)->greaterThanOrEqualTo(now());
    }
}
