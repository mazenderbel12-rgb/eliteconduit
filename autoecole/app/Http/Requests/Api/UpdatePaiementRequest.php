<?php

namespace App\Http\Requests\Api;


class UpdatePaiementRequest extends BaseApiRequest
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
            'Montant' => ['sometimes', 'numeric', 'min:0'],
            'Date_Paiement' => ['sometimes', 'nullable', 'date'],
            'Mode_Paiement' => ['sometimes', 'nullable', 'string', 'max:50'],
            'Statut' => ['sometimes', 'nullable', 'string', 'in:en_attente,paye'],
        ];
    }

    public function messages(): array
    {
        return [
            'Id_Candidat.uuid' => 'Id_Candidat doit etre un UUID valide.',
            'Id_Candidat.exists' => 'Le candidat selectionne n existe pas.',
            'Id_Personnel.uuid' => 'Id_Personnel doit etre un UUID valide.',
            'Id_Personnel.exists' => 'Le personnel selectionne n existe pas.',
            'Montant.numeric' => 'Montant doit etre un nombre.',
            'Montant.min' => 'Montant doit etre superieur ou egal a 0.',
            'Date_Paiement.date' => 'Date_Paiement doit etre une date valide (YYYY-MM-DD).',
            'Mode_Paiement.max' => 'Mode_Paiement ne doit pas depasser 50 caracteres.',
            'Statut.in' => 'Statut doit etre: en_attente ou Payer.',
        ];
    }
}

