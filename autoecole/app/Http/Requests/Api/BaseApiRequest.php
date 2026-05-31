<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class BaseApiRequest extends FormRequest
{
    protected function failedValidation(Validator $validator): void
    {
        $failed = $validator->failed();
        $shortErrors = [];

        foreach ($failed as $field => $rules) {
            $rule = array_key_first($rules);
            $shortErrors[$field] = $this->shortMessage($field, (string) $rule);
        }

        throw new HttpResponseException(
            response()->json([
                'message' => 'Saisie invalide.',
                'hint' => 'Corrigez les champs et reessayez.',
                'errors' => $shortErrors,
            ], 422)
        );
    }

    private function shortMessage(string $field, string $rule): string
    {
        return match (strtolower($rule)) {
            'required' => "$field obligatoire.",
            'string' => "$field doit etre un texte.",
            'email' => "$field email invalide.",
            'uuid' => "$field UUID invalide.",
            'exists' => "$field introuvable.",
            'unique' => "$field existe deja.",
            'min' => "$field trop court.",
            'max' => "$field trop long.",
            'date' => "$field date invalide.",
            'date_format' => "$field format invalide.",
            'before' => "$field doit etre avant aujourd hui.",
            'in' => "$field valeur non autorisee.",
            'numeric' => "$field doit etre numerique.",
            'boolean' => "$field doit etre true/false.",
            'regex' => "$field format invalide.",
            'prohibited' => "$field interdit ici.",
            default => "$field invalide.",
        };
    }
}
