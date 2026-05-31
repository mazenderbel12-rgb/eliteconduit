<?php

namespace App\Http\Requests\Api;


class LoginRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'Le champ login/email est obligatoire.',
            'login.string' => 'Le login/email doit etre un texte.',
            'login.max' => 'Le login/email ne doit pas depasser 150 caracteres.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.string' => 'Le mot de passe doit etre un texte.',
            'password.max' => 'Le mot de passe ne doit pas depasser 255 caracteres.',
        ];
    }
}

