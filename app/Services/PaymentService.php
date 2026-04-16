<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\OrderPaidNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    public function createOrder(User $user, Plan $plan): Order
    {
        $orderCode = 'PN' . now()->format('ymdHis') . strtoupper(Str::random(4));

        return Order::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'order_code' => $orderCode,
            'amount' => $plan->price,
            'status' => 'pending',
            'payment_method' => 'bank_transfer',
            'transfer_content' => 'PNH-' . $orderCode,
            'meta' => [
                'plan_slug' => $plan->slug,
            ],
        ]);
    }

    public function markOrderPaid(Order $order, ?string $transactionId = null): Order
    {
        if ($order->status === 'paid') {
            return $order;
        }

        return DB::transaction(function () use ($order, $transactionId) {
            $order->update([
                'status' => 'paid',
                'paid_at' => Carbon::now(),
                'transaction_id' => $transactionId,
            ]);

            $this->activateSubscription($order);

            $order->loadMissing(['plan', 'user']);
            $order->user->notify(new OrderPaidNotification($order));

            return $order->fresh(['plan', 'user']);
        });
    }

    private function activateSubscription(Order $order): void
    {
        $now = Carbon::now();
        $plan = $order->plan;

        Subscription::where('user_id', $order->user_id)
            ->where('status', 'active')
            ->update(['status' => 'expired']);

        Subscription::create([
            'user_id' => $order->user_id,
            'plan_id' => $order->plan_id,
            'starts_at' => $now,
            'ends_at' => $now->copy()->addDays($plan->duration_days),
            'status' => 'active',
            'payment_method' => 'bank_transfer',
            'transaction_id' => $order->transaction_id,
        ]);
    }
}
