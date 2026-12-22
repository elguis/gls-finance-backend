<?php

namespace App\Services;

use App\Models\User;
use App\Models\Plan;
use App\Models\Investment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InvestmentService
{
    public function __construct(
        protected WalletService $walletService,
        protected ReferralCommissionService $commissionService
    ) {}

    /**
     * Créer un investissement
     */
    public function createInvestment(
        User $user,
        Plan $plan
    ): Investment {

        return DB::transaction(function () use (
            $user,
            $plan
        ) {

            // Le montant est celui du plan
            $amount = $plan->amount;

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
                'end_date' => Carbon::now()->addDays($plan->duration),
                'status' => 'active',
            ]);

            // Générer la commission du parrain
            $this->commissionService->investmentCommission(
                $user,
                $amount
            );

            return $investment;
        });
    }
}
