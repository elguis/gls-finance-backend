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

        public function getReferralData(User $user): array
    {
        $filleuls = $user->referrals()
            ->select('id', 'name', 'phone', 'created_at')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($filleul) use ($user) {
                $gain = $user->commissions()
                    ->where('referred_user_id', $filleul->id)
                    ->sum('amount');

                return [
                    'id' => $filleul->id,
                    'name' => $filleul->name,
                    'phone' => $filleul->phone,
                    'created_at' => $filleul->created_at,
                    'gain' => (float) $gain,
                ];
            });

        return [
            'referral_code' => $user->referral_code,
            'total_filleuls' => $filleuls->count(),
            'total_gagne' => (float) $user->commissions()->sum('amount'),
            'filleuls' => $filleuls,
        ];
    }
}
