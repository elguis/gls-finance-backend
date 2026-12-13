<?php

namespace App\Services;

use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

class AdminWithdrawService
{

    public function __construct(
        protected WalletService $walletService
    ) {}



    /**
     * Approuver un retrait
     */
    public function approve(
        Withdrawal $withdrawal
    ) {

    if($withdrawal->status !== 'pending'){
        throw new \Exception('Ce retrait a déjà été traité');
    }

        return DB::transaction(function () use ($withdrawal) {

            $withdrawal->update([
                'status' => 'approved'
            ]);


            return $withdrawal;

        });

    }



    /**
     * Refuser un retrait
     */
    public function reject(
        Withdrawal $withdrawal,
        ?string $note = null
    ) {

    if($withdrawal->status !== 'pending'){
        throw new \Exception('Ce retrait a déjà été traité');
    }

        return DB::transaction(function () use (
            $withdrawal,
            $note
        ) {


            // Recréditer le portefeuille
            $this->walletService->credit(
                $withdrawal->user,
                $withdrawal->amount,
                'deposit',
                'Remboursement retrait refusé'
            );


            $withdrawal->update([

                'status' => 'rejected',

                'admin_note' => $note

            ]);


            return $withdrawal;

        });

    }
}
