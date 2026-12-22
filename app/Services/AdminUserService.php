<?php

namespace App\Services;

use App\Models\User;

class AdminUserService
{
    /**
     * Liste des utilisateurs avec wallet, parrain et compteurs
     */
    public function all()
    {
        return User::with(['wallet', 'sponsor:id,name,phone', 'roles:id,name'])
            ->withCount(['investments', 'referrals'])
            ->latest()
            ->get()
            ->map(function (User $user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'referral_code' => $user->referral_code,
                    'phone_verified_at' => $user->phone_verified_at,
                    'is_admin' => $user->hasRole('admin'),
                    'wallet_balance' => $user->wallet?->balance ?? 0,
                    'sponsor' => $user->sponsor ? [
                        'id' => $user->sponsor->id,
                        'name' => $user->sponsor->name,
                        'phone' => $user->sponsor->phone,
                    ] : null,
                    'investments_count' => $user->investments_count,
                    'referrals_count' => $user->referrals_count,
                    'created_at' => $user->created_at,
                ];
            });
    }
}
