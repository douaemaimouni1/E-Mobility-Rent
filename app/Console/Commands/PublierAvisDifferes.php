<?php

namespace App\Console\Commands;

use App\Models\Avis;
use App\Models\Reservation;
use App\Services\EvaluationService;
use Illuminate\Console\Command;

class PublierAvisDifferes extends Command
{
    protected $signature = 'avis:publier';
    protected $description = "Publie les avis unilatéraux 7 jours après la fin de la location";

    public function handle(): int
    {
        $limite = now()->subDays(EvaluationService::DELAI_AVIS_JOURS)->toDateString();

        $n = Avis::where('est_visible', false)
            ->whereIn('id_reservation', Reservation::select('id_reservation')->whereDate('date_fin', '<=', $limite))
            ->update(['est_visible' => true]);

        $this->info("$n avis publié(s).");
        return self::SUCCESS;
    }
}