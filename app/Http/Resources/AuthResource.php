<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{
    /**
     * Transformation de la réponse d'authentification.
     */
    public function toArray(Request $request): array
    {
        return [
            'token' => $this['token'],

            'user' => new UserResource(
                $this['user']
            ),
        ];
    }
}
