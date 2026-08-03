<?php

namespace App\Services;

use App\Models\Deposit;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DepositService
{
    protected WalletService $walletService;
    protected ReferralCommissionService $commissionService;


    public function __construct(
        WalletService $walletService,
        ReferralCommissionService $commissionService
    ) {
        $this->walletService = $walletService;
        $this->commissionService = $commissionService;
    }


    /**
     * Créer une demande de dépôt
     */
    public function create(
        User $user,
        float $amount,
        string $method
    ): Deposit {

        return Deposit::create([
            'user_id' => $user->id,
            'amount' => $amount,
            'method' => $method,
            'status' => 'pending',
        ]);
    }


    /**
     * Approuver un dépôt
     */
    public function approve(Deposit $deposit)
    {
        if ($deposit->status !== 'pending') {
            throw new \Exception(
                'Ce dépôt a déjà été traité.'
            );
        }


        DB::transaction(function () use ($deposit) {


            // Créditer le portefeuille du déposant
            $this->walletService->credit(
                $deposit->user,
                $deposit->amount,
                'deposit',
                'Dépôt approuvé'
            );


            // Générer la commission du parrain
            $this->commissionService->depositCommission(
                $deposit->user,
                $deposit->amount
            );


            // Changer le statut du dépôt
            $deposit->update([
                'status' => 'completed',
            ]);

        });


        return $deposit->fresh();
    }



    /**
     * Rejeter un dépôt
     */
    public function reject(
        Deposit $deposit,
        ?string $note = null
    ) {

        if ($deposit->status !== 'pending') {
            throw new \Exception(
                'Ce dépôt a déjà été traité.'
            );
        }


        $deposit->update([
            'status' => 'rejected',
            'admin_note' => $note,
        ]);


        return $deposit->fresh();
    }
}
