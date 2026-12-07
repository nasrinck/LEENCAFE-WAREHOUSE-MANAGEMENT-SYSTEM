<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\StockAlertService;

class CheckExpiredStock extends Command
{
    protected $signature = 'stock:check-expired';

    protected $description = 'Check expired warehouse stock and create notifications';

    public function handle(): int
    {
        StockAlertService::checkExpiredStock();

        $this->info('Expired stock check completed successfully.');

        return self::SUCCESS;
    }
}