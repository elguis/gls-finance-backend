<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Support\PhoneNumber;

class RegisterRequest extends FormRequest
{
    /**
     * Autorise l'utilisation de cette requête.
     */
    public function authorize(): bool
    {
        return true;
    }


    /**
     * Règles de validation de l'inscription.
     */
    public function rules(): array
    {
        return [

            // Nom complet de l'utilisateur
            'name' => [
                'required',
                'string',
                'max:255',
            ],


            // Numéro de téléphone utilisé pour l'authentification
            'phone' => [
                'required',
                'string',
                'regex:/^\+2376\d{8}$/',
                'unique:users,phone',
            ],


            // Mot de passe avec confirmation obligatoire
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'sponsor_code' => [
                'nullable',
                'exists:users,referral_code'
            ],

        ];
    }


    /**
     * Messages personnalisés.
     */
    public function messages(): array
    {
        return [

            'name.required' => 'Le nom est obligatoire.',

            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.unique' => 'Ce numéro est déjà utilisé.',

            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit avoir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',

        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('phone')) {
            $this->merge([
                'phone' => PhoneNumber::normalize($this->input('phone')),
            ]);
        }
    }
}
