<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Support\PhoneNumber;

class VerifyOtpRequest extends FormRequest
{
    /**
     * Autoriser la requête
     */
    public function authorize(): bool
    {
        return true;
    }


    /**
     * Règles de validation
     */
    public function rules(): array
    {
        return [

            // Numéro de téléphone obligatoire
            'phone' => [
                'required',
                'string'
            ],

            // Code OTP à 6 chiffres
            'code' => [
                'required',
                'digits:6'
            ],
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
