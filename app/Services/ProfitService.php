<?php

namespace App\Services;

use App\Models\Investment;
use App\Models\User;
use Illuminate\Support\Carbon;

class ProfitService
{

    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Ajouter les profits journaliers
     */
    public function calculateDailyProfits()
    {
        $investments = Investment::where('status', 'active')
            ->get();

        foreach ($investments as $investment) {

            // Déjà payé aujourd'hui : on saute
            if ($investment->last_profit_date &&
                Carbon::parse($investment->last_profit_date)->isToday()) {
                continue;
            }

            // Vérifier si l'investissement est arrivé à échéance
            if (now()->gt($investment->end_date)) {

                $investment->update([
                    'status' => 'completed'
                ]);

                continue;
            }

            // Ajouter le gain du jour
            $investment->earned += $investment->daily_gain;

            // Créditer le portefeuille de l'utilisateur
            $this->walletService->credit(
                $investment->user,
                $investment->daily_gain,
                'profit',
                'Profit journalier investissement'
            );

            // Retenir la date du versement
            $investment->last_profit_date = now()->toDateString();

            // Vérifier si le gain total est atteint
            if ($investment->earned >= $investment->total_gain) {

                $investment->earned = $investment->total_gain;
                $investment->status = 'completed';
            }

            $investment->save();
        }

        return true;
    }
}
