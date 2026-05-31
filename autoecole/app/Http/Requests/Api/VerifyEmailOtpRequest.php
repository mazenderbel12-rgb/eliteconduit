<?php

namespace App\Http\Requests\Api;

class VerifyEmailOtpRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:150'],
            'otp' => ['required', 'digits:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'Login ou email obligatoire.',
            'login.string' => 'Login ou email doit etre un texte.',
            'login.max' => 'Login ou email trop long.',
            'otp.required' => 'Code OTP obligatoire.',
            'otp.digits' => 'Code OTP doit contenir 6 chiffres.',
        ];
    }
}
