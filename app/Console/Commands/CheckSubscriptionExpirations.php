<?php

namespace App\Console\Commands;

use App\Services\SubscriptionService;
use Illuminate\Console\Command;

class CheckSubscriptionExpirations extends Command
{
    protected $signature = 'subscriptions:check-expirations';

    protected $description = 'Met à jour les abonnements en période de grâce (10 jours) ou expirés.';

    public function handle(SubscriptionService $service): int
    {
        $result = $service->checkExpirations();

        $this->info("Abonnements passés en période de grâce : {$result['past_due']}");
        $this->info("Abonnements expirés : {$result['expired']}");

        return self::SUCCESS;
    }
}
