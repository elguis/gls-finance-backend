<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Investment;
use Illuminate\Support\Carbon;
use App\Services\ProfitService;

#[Signature('investments:process')]
#[Description('Calculer les profits journaliers des investissements')]
class ProcessInvestments extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(ProfitService $profitService): int
    {
        $profitService->calculateDailyProfits();

        $this->info('Profits journaliers calculés avec succès.');

        return self::SUCCESS;
    }
}
