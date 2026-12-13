<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transformation de l'utilisateur en JSON.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,

            'phone_verified' =>
                !is_null($this->phone_verified_at),

            'referral_code' => $this->referral_code,

            'roles' => $this->getRoleNames(),

            'created_at' => $this->created_at,
        ];
    }
}
