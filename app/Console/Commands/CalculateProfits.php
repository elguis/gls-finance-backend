<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ProfitService;

class CalculateProfits extends Command
{
    /**
     * Nom de la commande
     */
    protected $signature = 'profits:calculate';


    /**
     * Description
     */
    protected $description = 'Calculer les profits journaliers des investissements';


    /**
     * Exécution
     */
    public function handle(ProfitService $profitService)
    {
        $profitService->calculateDailyProfits();
        $this->info('Profits journaliers calculés avec succès.');

        return Command::SUCCESS;
    }
}
