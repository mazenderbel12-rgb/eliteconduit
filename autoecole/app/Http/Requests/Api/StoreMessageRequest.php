<?php

namespace App\Http\Requests\Api;


class StoreMessageRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Id_Expediteur' => ['sometimes', 'uuid', 'exists:utilisateurs,Id_Utilisateur'],
            'Id_Destinataire' => ['required', 'uuid', 'exists:utilisateurs,Id_Utilisateur'],
            'Contenu' => ['required', 'string', 'min:1'],
            'EstLu' => ['sometimes', 'boolean'],
            'DateEnvoi' => ['sometimes', 'date'],
            'DateLecture' => ['sometimes', 'nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'Id_Expediteur.uuid' => 'Id_Expediteur doit etre un UUID valide.',
            'Id_Expediteur.exists' => 'L expediteur selectionne n existe pas.',
            'Id_Destinataire.required' => 'Id_Destinataire est obligatoire.',
            'Id_Destinataire.uuid' => 'Id_Destinataire doit etre un UUID valide.',
            'Id_Destinataire.exists' => 'Le destinataire selectionne n existe pas.',
            'Contenu.required' => 'Le contenu du message est obligatoire.',
            'Contenu.min' => 'Le contenu du message ne peut pas etre vide.',
            'EstLu.boolean' => 'EstLu doit etre true ou false.',
            'DateEnvoi.date' => 'DateEnvoi doit etre une date valide.',
            'DateLecture.date' => 'DateLecture doit etre une date valide.',
        ];
    }
}

