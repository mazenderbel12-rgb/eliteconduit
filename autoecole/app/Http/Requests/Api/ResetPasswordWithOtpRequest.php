<?php

namespace App\Http\Requests\Api;

class ResetPasswordWithOtpRequest extends BaseApiRequest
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
            'otp' => ['required', 'digits:6'],
            'new_password' => ['required', 'string', 'min:8', 'max:255', 'confirmed', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/'],
        ];
    }

    public function messages(): array
    {
        return [
            'identifier.required' => 'Login ou email obligatoire.',
            'method.required' => 'Methode obligatoire.',
            'method.in' => 'Methode doit etre email.',
            'otp.required' => 'Code OTP obligatoire.',
            'otp.digits' => 'Code OTP doit contenir 6 chiffres.',
            'new_password.required' => 'Nouveau mot de passe obligatoire.',
            'new_password.min' => 'Nouveau mot de passe: minimum 8 caracteres.',
            'new_password.max' => 'Nouveau mot de passe trop long.',
            'new_password.confirmed' => 'Confirmation du mot de passe invalide.',
            'new_password.regex' => 'Mot de passe: majuscule, chiffre et caractere special obligatoires.',
        ];
    }
}
