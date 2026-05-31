<?php

namespace App\Http\Requests\Api;


class UpdateSeanceRequest extends BaseApiRequest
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
            'DateSeance' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'HeureSeance' => ['sometimes', 'nullable', 'date_format:H:i:s'],
            'TypeSeance' => ['sometimes', 'string', 'in:code,conduite,parking'],
            'Duree' => ['sometimes', 'nullable', 'string', 'max:50'],
            'Statut' => ['sometimes', 'string', 'in:annule,annuler,absence,a_venir,en_cours,termine'],
            'Remarque' => ['sometimes', 'nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'Id_Candidat.uuid' => 'Id_Candidat doit etre un UUID valide.',
            'Id_Candidat.exists' => 'Le candidat selectionne n existe pas.',
            'Id_Personnel.uuid' => 'Id_Personnel doit etre un UUID valide.',
            'Id_Personnel.exists' => 'Le personnel selectionne n existe pas.',
            'DateSeance.date_format' => 'DateSeance doit etre une date valide (YYYY-MM-DD).',
            'HeureSeance.date_format' => 'HeureSeance doit etre au format HH:MM:SS.',
            'TypeSeance.in' => 'TypeSeance doit etre: code, conduite ou parking.',
            'Duree.max' => 'Duree ne doit pas depasser 50 caracteres.',
            'Statut.in' => 'Statut en modification doit etre: annule/annuler/absence/a_venir/en_cours/termine.',
            'Remarque.string' => 'Remarque doit etre un texte.',
        ];
    }
}


