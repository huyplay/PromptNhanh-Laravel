<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Services\BankTransferSyncService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('payments:sync-bank-transfers', function (BankTransferSyncService $syncService) {
    $result = $syncService->syncPendingOrders();

    $this->info('Checked transactions: ' . $result['checked']);
    $this->info('Matched orders: ' . $result['matched']);
})->purpose('Sync pending orders with bank transfer transactions');

Schedule::command('payments:sync-bank-transfers')->everyFiveMinutes();
