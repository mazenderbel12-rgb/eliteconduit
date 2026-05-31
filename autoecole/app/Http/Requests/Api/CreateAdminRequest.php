<?php

namespace App\Http\Requests\Api;


class CreateAdminRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Nom' => ['required', 'string', 'min:2', 'max:100'],
            'Prenom' => ['required', 'string', 'min:2', 'max:100'],
            'Email' => ['required', 'email', 'max:150', 'unique:utilisateurs,Email'],
            'Telephone' => ['required', 'string', 'regex:/^[0-9+\s-]{8,20}$/'],
            'DateDeNaissance' => ['required', 'date', 'before:today'],
            'Login' => ['required', 'string', 'min:4', 'max:100', 'unique:utilisateurs,Login'],
            'MotDePasse' => ['required', 'string', 'min:8', 'max:255', 'confirmed', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/'],
        ];
    }

    public function messages(): array
    {
        return [
            'Nom.required' => 'Le nom est obligatoire.',
            'Nom.min' => 'Le nom doit contenir au moins 2 caracteres.',
            'Nom.max' => 'Le nom ne doit pas depasser 100 caracteres.',
            'Prenom.required' => 'Le prenom est obligatoire.',
            'Prenom.min' => 'Le prenom doit contenir au moins 2 caracteres.',
            'Prenom.max' => 'Le prenom ne doit pas depasser 100 caracteres.',
            'Email.required' => 'L email est obligatoire.',
            'Email.email' => 'Entrez une adresse email valide (ex: nom@mail.com).',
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
            'MotDePasse.required' => 'Le mot de passe est obligatoire.',
            'MotDePasse.min' => 'Le mot de passe doit contenir au moins 8 caracteres.',
            'MotDePasse.max' => 'Le mot de passe ne doit pas depasser 255 caracteres.',
            'MotDePasse.regex' => 'Le mot de passe doit contenir au moins une majuscule, un chiffre et un caractere special.',
            'MotDePasse.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ];
    }
}

