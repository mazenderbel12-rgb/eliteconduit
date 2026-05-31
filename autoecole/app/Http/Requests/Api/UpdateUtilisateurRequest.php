<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

class UpdateUtilisateurRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = (string) $this->route('utilisateur');
        if ($userId === '') {
            $userId = (string) $this->route('id');
        }

        return self::rulesFor($userId);
    }

    public static function rulesFor(string $userId): array
    {
        return [
            'Nom' => ['sometimes', 'required', 'string', 'min:2', 'max:100'],
            'Prenom' => ['sometimes', 'required', 'string', 'min:2', 'max:100'],
            'Email' => [
                'sometimes',
                'required',
                'email',
                'max:150',
                Rule::unique('utilisateurs', 'Email')->ignore($userId, 'Id_Utilisateur'),
            ],
            'Telephone' => ['sometimes', 'required', 'string', 'regex:/^[0-9+\s-]{8,20}$/'],
            'DateDeNaissance' => ['sometimes', 'required', 'date', 'before:today'],
            'Login' => [
                'sometimes',
                'required',
                'string',
                'min:4',
                'max:100',
                Rule::unique('utilisateurs', 'Login')->ignore($userId, 'Id_Utilisateur'),
            ],
        ];
    }

    public function messages(): array
    {
        return self::messagesMap();
    }

    public static function messagesMap(): array
    {
        return [
            'Nom.required' => 'Le nom est obligatoire.',
            'Nom.min' => 'Le nom doit contenir au moins 2 caracteres.',
            'Nom.max' => 'Le nom ne doit pas depasser 100 caracteres.',
            'Prenom.required' => 'Le prenom est obligatoire.',
            'Prenom.min' => 'Le prenom doit contenir au moins 2 caracteres.',
            'Prenom.max' => 'Le prenom ne doit pas depasser 100 caracteres.',
            'Email.required' => 'L email est obligatoire.',
            'Email.email' => 'Entrez une adresse email valide.',
            'Email.max' => 'L email ne doit pas depasser 150 caracteres.',
            'Email.unique' => 'Cet email existe deja.',
            'Telephone.required' => 'Le numero de telephone est obligatoire.',
            'Telephone.regex' => 'Le telephone doit contenir entre 8 et 20 caracteres (chiffres, +, espace ou -).',
            'DateDeNaissance.required' => 'La date de naissance est obligatoire.',
            'DateDeNaissance.date' => 'La date de naissance doit etre une date valide.',
            'DateDeNaissance.before' => 'La date de naissance doit etre avant aujourd hui.',
            'Login.required' => 'Le login est obligatoire.',
            'Login.min' => 'Le login doit contenir au moins 4 caracteres.',
            'Login.max' => 'Le login ne doit pas depasser 100 caracteres.',
            'Login.unique' => 'Ce login existe deja.',
        ];
    }
}
