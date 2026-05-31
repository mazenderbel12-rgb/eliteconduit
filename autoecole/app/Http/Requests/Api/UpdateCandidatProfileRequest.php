<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

class UpdateCandidatProfileRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = (string) optional($this->user())->Id_Utilisateur;

        return [
            'Nom' => ['sometimes', 'string', 'min:2', 'max:100'],
            'Prenom' => ['sometimes', 'string', 'min:2', 'max:100'],
            'Email' => [
                'sometimes',
                'email',
                'max:150',
                Rule::unique('utilisateurs', 'Email')->ignore($userId, 'Id_Utilisateur'),
            ],
            'Telephone' => ['sometimes', 'string', 'regex:/^[0-9+\s-]{8,20}$/'],
            'DateDeNaissance' => ['sometimes', 'date', 'before:today'],
            'Login' => [
                'sometimes',
                'string',
                'min:4',
                'max:100',
                Rule::unique('utilisateurs', 'Login')->ignore($userId, 'Id_Utilisateur'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'Email.unique' => 'Email deja utilise.',
            'Login.unique' => 'Login deja utilise.',
            'Telephone.regex' => 'Telephone invalide.',
            'DateDeNaissance.before' => 'Date de naissance invalide.',
        ];
    }
}

