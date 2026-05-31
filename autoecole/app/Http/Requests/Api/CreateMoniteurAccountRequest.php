<?php

namespace App\Http\Requests\Api;


class CreateMoniteurAccountRequest extends BaseApiRequest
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
            'MotDePasse' => ['required', 'string', 'min:8', 'max:255', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/'],
            'Id_Vehicule' => ['required', 'uuid', 'exists:vehicules,Id_Vehicule'],
        ];
    }

    public function messages(): array
    {
        return [
            'Nom.required' => 'Le nom est obligatoire.',
            'Prenom.required' => 'Le prenom est obligatoire.',
            'Email.required' => 'L email est obligatoire.',
            'Email.email' => 'Entrez une adresse email valide (ex: nom@mail.com).',
            'Email.unique' => 'Cet email existe deja.',
            'Telephone.required' => 'Le numero de telephone est obligatoire.',
            'Telephone.regex' => 'Le telephone doit contenir entre 8 et 20 caracteres (chiffres, +, espace ou -).',
            'DateDeNaissance.required' => 'La date de naissance est obligatoire.',
            'DateDeNaissance.before' => 'La date de naissance doit etre avant aujourd hui.',
            'Login.required' => 'Le login est obligatoire.',
            'Login.unique' => 'Ce login existe deja.',
            'MotDePasse.required' => 'Le mot de passe est obligatoire.',
            'MotDePasse.min' => 'Le mot de passe doit contenir au moins 8 caracteres.',
            'MotDePasse.regex' => 'Le mot de passe doit contenir au moins une majuscule, un chiffre et un caractere special.',
            'Id_Vehicule.required' => 'Le vehicule est obligatoire pour un moniteur.',
            'Id_Vehicule.uuid' => 'Id_Vehicule doit etre un UUID valide.',
            'Id_Vehicule.exists' => 'Le vehicule selectionne n existe pas.',
        ];
    }
}

