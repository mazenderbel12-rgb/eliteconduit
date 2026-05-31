<?php

namespace App\Http\Requests\Api;


class StoreExamenRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Id_Candidat' => ['required', 'uuid', 'exists:candidats,Id_Candidat'],
            'Id_Personnel' => ['required', 'uuid', 'exists:personnels,Id_Personnel'],
            'DateExamen' => ['required', 'date'],
            'HeureExamen' => ['required', 'date_format:H:i:s'],
            'TypeExamen' => ['required', 'string', 'in:code,conduite,parking'],
            'Lieu' => ['required', 'string', 'max:150'],
            'Resultat' => ['required', 'string', 'in:en_attente,reussi,echec,annule,valide,non valide,echoue'],
        ];
    }

    public function messages(): array
    {
        return [
            'Id_Candidat.required' => 'Id_Candidat est obligatoire.',
            'Id_Candidat.uuid' => 'Id_Candidat doit etre un UUID valide.',
            'Id_Candidat.exists' => 'Le candidat selectionne n existe pas.',
            'Id_Personnel.required' => 'Id_Personnel est obligatoire.',
            'Id_Personnel.uuid' => 'Id_Personnel doit etre un UUID valide.',
            'Id_Personnel.exists' => 'Le personnel selectionne n existe pas.',
            'DateExamen.required' => 'DateExamen est obligatoire.',
            'DateExamen.date' => 'DateExamen doit etre une date valide (YYYY-MM-DD).',
            'HeureExamen.required' => 'HeureExamen est obligatoire.',
            'HeureExamen.date_format' => 'HeureExamen doit etre au format HH:MM:SS.',
            'TypeExamen.required' => 'TypeExamen est obligatoire.',
            'TypeExamen.in' => 'TypeExamen doit etre: code, conduite ou parking.',
            'Lieu.required' => 'Lieu est obligatoire.',
            'Lieu.max' => 'Lieu ne doit pas depasser 150 caracteres.',
            'Resultat.required' => 'Resultat est obligatoire.',
            'Resultat.in' => 'Resultat doit etre: en_attente, reussi, echec, annule, valide, non valide ou echoue.',
        ];
    }
}

