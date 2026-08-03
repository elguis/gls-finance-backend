<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class ReferralService
{
    /**
     * Générer un code de parrainage unique
     */
    public function generateCode(): string
    {
        do {

            $code = strtoupper(
                Str::random(8)
            );

        } while (
            User::where(
                'referral_code',
                $code
            )->exists()
        );


        return $code;
    }


    /**
     * Trouver le parrain avec son code
     */
    public function findSponsor(
        ?string $code
    ): ?User {

        if (!$code) {
            return null;
        }

        return User::where(
            'referral_code',
            $code
        )->first();
    }
}
