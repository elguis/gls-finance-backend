<?php

namespace App\Services;

use App\Models\User;
use App\Models\ReferralCommission;

class ReferralCommissionService
{

    public function __construct(
        protected WalletService $walletService
    )
    {}

    /**
     * Commission sur un dépôt
     */
    public function depositCommission(
        User $user,
        float $amount
    ) {

        // Vérifier si l'utilisateur a un parrain
        if (!$user->referred_by) {
            return null;
        }

        $sponsor = $user->sponsor ?? User::find($user->referred_by);
        if(!$sponsor)
        {
            return null;
        }

        $percentage = 5;


        $commission =
            ($amount * $percentage) / 100;


        $record = ReferralCommission::create([

            // Le parrain reçoit
            'user_id' => $user->referred_by,

            // Le filleul concerné
            'referred_user_id' => $user->id,

            'type' => 'deposit',

            'amount' => $commission,

            'percentage' => $percentage,

            'description' =>
                'Commission dépôt filleul',

        ]);

        // On paie le parrain
        $this->walletService->credit(
            $sponsor,
            $commission,
            'commission',
            'Comission dépôt filleul ' . $user->name
        );

        return $record;
    }
}
