<?php

namespace App\Console\Commands;

use App\Models\Periode;
use Illuminate\Console\Command;

class CloseExpiredPeriodes extends Command
{
    protected $signature = 'periodes:close-expired';

    protected $description = 'Ferme automatiquement les périodes scolaires dont la date de fin est atteinte ou dépassée.';

    public function handle(): int
    {
        $closedCount = Periode::fermerPeriodesExpirees(null, true);

        $this->info("Périodes scolaires fermées automatiquement : {$closedCount}");

        return self::SUCCESS;
    }
}
