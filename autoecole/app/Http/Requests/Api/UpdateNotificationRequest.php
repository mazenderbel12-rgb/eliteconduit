<?php

namespace App\Http\Requests\Api;


class UpdateNotificationRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Id_Utilisateur' => ['sometimes', 'uuid', 'exists:utilisateurs,Id_Utilisateur'],
            'Titre' => ['sometimes', 'nullable', 'string', 'max:150'],
            'Message' => ['sometimes', 'string', 'min:1'],
            'EstLue' => ['sometimes', 'boolean'],
            'DateCreation' => ['sometimes', 'date'],
            'DateLecture' => ['sometimes', 'nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'Id_Utilisateur.uuid' => 'Id_Utilisateur doit etre un UUID valide.',
            'Id_Utilisateur.exists' => 'L utilisateur selectionne n existe pas.',
            'Titre.max' => 'Titre ne doit pas depasser 150 caracteres.',
            'Message.min' => 'Le message de notification ne peut pas etre vide.',
            'EstLue.boolean' => 'EstLue doit etre true ou false.',
            'DateCreation.date' => 'DateCreation doit etre une date valide.',
            'DateLecture.date' => 'DateLecture doit etre une date valide.',
        ];
    }
}

