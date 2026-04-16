<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class BankTransferSyncService
{
    /**
     * @return array{matched:int,checked:int}
     */
    public function syncPendingOrders(): array
    {
        if (!config('services.bank_checker.enabled')) {
            return ['matched' => 0, 'checked' => 0];
        }

        $transactions = $this->fetchTransactions();

        if ($transactions->isEmpty()) {
            return ['matched' => 0, 'checked' => 0];
        }

        $paymentService = app(PaymentService::class);
        $matched = 0;

        $pendingOrders = Order::query()
            ->where('status', 'pending')
            ->latest()
            ->limit(200)
            ->get();

        foreach ($pendingOrders as $order) {
            $tx = $transactions->first(function (array $item) use ($order) {
                return $this->isMatchedTransaction($order, $item);
            });

            if ($tx === null) {
                continue;
            }

            $transactionId = (string) ($tx['transaction_id'] ?? $tx['reference'] ?? $tx['id'] ?? '');
            $paymentService->markOrderPaid($order, $transactionId !== '' ? $transactionId : null);
            $matched++;
        }

        return ['matched' => $matched, 'checked' => $transactions->count()];
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function fetchTransactions(): Collection
    {
        $endpoint = (string) config('services.bank_checker.endpoint');

        if ($endpoint === '') {
            return collect();
        }

        $response = Http::timeout((int) config('services.bank_checker.timeout', 10))
            ->withToken((string) config('services.bank_checker.token'))
            ->withOptions(['verify' => (bool) config('services.bank_checker.verify_ssl', true)])
            ->get($endpoint, [
                'account_number' => config('services.bank_checker.account_number'),
                'limit' => 100,
            ]);

        if (!$response->successful()) {
            return collect();
        }

        $payload = $response->json();
        $items = Arr::get($payload, 'data.transactions', Arr::get($payload, 'transactions', []));

        if (!is_array($items)) {
            return collect();
        }

        return collect($items)->filter(fn($item) => is_array($item))->values();
    }

    /**
     * @param  array<string, mixed>  $transaction
     */
    private function isMatchedTransaction(Order $order, array $transaction): bool
    {
        $description = strtolower((string) ($transaction['description'] ?? $transaction['content'] ?? ''));
        $transactionAmount = (float) ($transaction['amount'] ?? 0);

        if ($description === '' || !str_contains($description, strtolower($order->transfer_content))) {
            return false;
        }

        return abs($transactionAmount - (float) $order->amount) < 0.01;
    }
}
