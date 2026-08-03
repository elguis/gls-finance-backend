<?php

namespace App\Services;

use App\Models\User;
use App\Models\Plan;
use App\Models\Investment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Services\WalletService;

class InvestmentService
{

    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Créer un investissement
     */
    public function createInvestment(
        User $user,
        Plan $plan,
        float $amount
    ): Investment {

        return DB::transaction(function () use (
            $user,
            $plan,
            $amount
        ) {


            // Vérifier que le montant correspond au plan
            if ($amount < $plan->amount) {
                throw new \Exception(
                    "Montant insuffisant pour ce plan."
                );
            }

            // Calcul du gain journalier
            $dailyGain =
                ($amount * $plan->daily_percentage) / 100;

            // Calcul du gain total
            $totalGain =
                $dailyGain * $plan->duration;

                // Débiter le portefeuille
            $this->walletService->debit(
                $user,
                $amount,
                'investment',
                'Investissement dans le plan '.$plan->name
            );

            // Création de l'investissement
            $investment = Investment::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'amount' => $amount,
                'daily_gain' => $dailyGain,
                'total_gain' => $totalGain,
                'earned' => 0,
                'start_date' => Carbon::now(),
                'end_date' => Carbon::now()
                    ->addDays($plan->duration),
                'status' => 'active',
            ]);

            return $investment;
        });
    }
}
