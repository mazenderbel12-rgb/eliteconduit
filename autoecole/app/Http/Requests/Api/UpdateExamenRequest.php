<?php

namespace App\Http\Requests\Api;


class UpdateExamenRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Id_Candidat' => ['sometimes', 'uuid', 'exists:candidats,Id_Candidat'],
            'Id_Personnel' => ['sometimes', 'uuid', 'exists:personnels,Id_Personnel'],
            'DateExamen' => ['sometimes', 'nullable', 'date'],
            'HeureExamen' => ['sometimes', 'nullable', 'date_format:H:i:s'],
            'TypeExamen' => ['sometimes', 'string', 'in:code,conduite,parking'],
            'Lieu' => ['sometimes', 'nullable', 'string', 'max:150'],
            'Resultat' => ['sometimes', 'nullable', 'string', 'in:en_attente,reussi,echec,annule,valide,non valide,echoue'],
        ];
    }

    public function messages(): array
    {
        return [
            'Id_Candidat.uuid' => 'Id_Candidat doit etre un UUID valide.',
            'Id_Candidat.exists' => 'Le candidat selectionne n existe pas.',
            'Id_Personnel.uuid' => 'Id_Personnel doit etre un UUID valide.',
            'Id_Personnel.exists' => 'Le personnel selectionne n existe pas.',
            'DateExamen.date' => 'DateExamen doit etre une date valide (YYYY-MM-DD).',
            'HeureExamen.date_format' => 'HeureExamen doit etre au format HH:MM:SS.',
            'TypeExamen.in' => 'TypeExamen doit etre: code, conduite ou parking.',
            'Lieu.max' => 'Lieu ne doit pas depasser 150 caracteres.',
            'Resultat.in' => 'Resultat doit etre: en_attente, reussi, echec, annule, valide, non valide ou echoue.',
        ];
    }
}

