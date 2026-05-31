<?php

namespace App\Http\Requests\Api;

class RequestPasswordResetCodeRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string', 'max:150'],
            'method' => ['required', 'string', 'in:email'],
        ];
    }

    public function messages(): array
    {
        return [
            'identifier.required' => 'Login ou email obligatoire.',
            'identifier.string' => 'Identifiant invalide.',
            'identifier.max' => 'Identifiant trop long.',
            'method.required' => 'Methode obligatoire.',
            'method.in' => 'Methode doit etre email.',
        ];
    }
}
