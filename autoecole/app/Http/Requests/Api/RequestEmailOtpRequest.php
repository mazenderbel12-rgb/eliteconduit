<?php

namespace App\Http\Requests\Api;

class RequestEmailOtpRequest extends BaseApiRequest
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
            'login.required' => 'Login ou email obligatoire.',
            'login.string' => 'Login ou email doit etre un texte.',
            'login.max' => 'Login ou email trop long.',
            'password.required' => 'Mot de passe obligatoire.',
            'password.string' => 'Mot de passe doit etre un texte.',
            'password.max' => 'Mot de passe trop long.',
        ];
    }
}
