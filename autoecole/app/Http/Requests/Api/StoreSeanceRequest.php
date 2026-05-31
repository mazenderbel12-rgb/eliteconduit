<?php

namespace App\Http\Requests\Api;


class StoreSeanceRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Id_Candidat' => ['required', 'uuid', 'exists:candidats,Id_Candidat'],
            'Id_Personnel' => ['sometimes', 'uuid', 'exists:personnels,Id_Personnel'],
            'DateSeance' => ['nullable', 'date_format:Y-m-d'],
            'HeureSeance' => ['nullable', 'date_format:H:i:s'],
            'TypeSeance' => ['required', 'string', 'in:code,conduite,parking'],
            'Duree' => ['nullable', 'string', 'max:50'],
            'Statut' => ['prohibited'],
            'Remarque' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'Id_Candidat.required' => 'Id_Candidat est obligatoire.',
            'Id_Candidat.uuid' => 'Id_Candidat doit etre un UUID valide.',
            'Id_Candidat.exists' => 'Le candidat selectionne n existe pas.',
            'Id_Personnel.uuid' => 'Id_Personnel doit etre un UUID valide.',
            'Id_Personnel.exists' => 'Le personnel selectionne n existe pas.',
            'DateSeance.date_format' => 'DateSeance doit etre une date valide (YYYY-MM-DD).',
            'HeureSeance.date_format' => 'HeureSeance doit etre au format HH:MM:SS.',
            'TypeSeance.required' => 'TypeSeance est obligatoire.',
            'TypeSeance.in' => 'TypeSeance doit etre: code, conduite ou parking.',
            'Duree.max' => 'Duree ne doit pas depasser 50 caracteres.',
            'Statut.prohibited' => 'Statut est calcule automatiquement, ne pas le saisir a la creation.',
            'Remarque.string' => 'Remarque doit etre un texte.',
        ];
    }
}

