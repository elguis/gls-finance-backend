<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    /**
     * Autorise la requête.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation des données.
     */
    public function rules(): array
    {
        return [
            'phone' => ['required', 'string'],

            'password' => [
                'required',
                'confirmed',
                'min:8',
            ],
        ];
    }
}
