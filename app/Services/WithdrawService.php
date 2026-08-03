<?php

namespace App\Services;

use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

class WithdrawService
{

    public function __construct(
        protected WalletService $walletService
    ) {}


    /**
     * Créer une demande de retrait
     */
    public function createWithdrawal(
        User $user,
        float $amount
    ): Withdrawal {

        return DB::transaction(function () use (
            $user,
            $amount
        ) {

            // Débiter le portefeuille
            $this->walletService->debit(
                $user,
                $amount,
                'withdrawal',
                'Demande de retrait'
            );

            // Créer la demande de retrait
            return Withdrawal::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'status' => 'pending',
            ]);

        });

    }
}
