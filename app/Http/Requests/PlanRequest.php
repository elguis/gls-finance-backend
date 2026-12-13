<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlanRequest extends FormRequest
{
    /**
     * Autoriser la requête.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation.
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'amount' => [
                'required',
                'numeric',
                'min:1',
            ],

            'duration' => [
                'required',
                'integer',
                'min:1',
            ],

            'daily_percentage' => [
                'required',
                'numeric',
                'min:0',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ];
    }

    /**
     * Messages personnalisés.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du plan est obligatoire.',

            'amount.required' => 'Le montant est obligatoire.',
            'amount.numeric' => 'Le montant doit être un nombre.',
            'amount.min' => 'Le montant doit être supérieur à zéro.',

            'duration.required' => 'La durée est obligatoire.',
            'duration.integer' => 'La durée doit être un entier.',
            'duration.min' => 'La durée doit être supérieure à zéro.',

            'daily_percentage.required' => 'Le pourcentage journalier est obligatoire.',
            'daily_percentage.numeric' => 'Le pourcentage journalier doit être un nombre.',
            'daily_percentage.min' => 'Le pourcentage journalier ne peut pas être négatif.',

            'status.required' => 'Le statut est obligatoire.',
            'status.boolean' => 'Le statut est invalide.',
        ];
    }
}
