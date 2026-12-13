<?php

namespace App\Console\Commands;

use App\Models\Premium;
use Illuminate\Console\Command;

class ExpirerPremiums extends Command
{
    protected $signature = 'premium:expirer';
    protected $description = "Désactive les options premium dont la date de fin est passée (RG5)";

    public function handle(): int
    {
        // Toutes les options premium actives dont la date de fin est dépassée
        $n = Premium::where('statut', 'ACTIVE')
            ->where('date_fin', '<', now())
            ->update(['statut' => 'EXPIREE']);

        $this->info("$n option(s) premium expirée(s).");
        return self::SUCCESS;
    }
}
