<?php

namespace App\Http\Requests\Api;

class ChangeCandidatPasswordRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'max:255', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/', 'different:current_password', 'confirmed'],
            'new_password_confirmation' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'Ancien mot de passe obligatoire.',
            'new_password.min' => 'Nouveau mot de passe: min 8 caracteres.',
            'new_password.regex' => 'Nouveau mot de passe: majuscule + chiffre + caractere special obligatoires.',
            'new_password.different' => 'Nouveau mot de passe doit etre different de l ancien.',
            'new_password.confirmed' => 'Confirmation mot de passe invalide.',
            'new_password_confirmation.required' => 'Confirmation mot de passe obligatoire.',
        ];
    }
}

