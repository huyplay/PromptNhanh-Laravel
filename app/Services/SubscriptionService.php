<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;

class SubscriptionService
{
    public function hasActiveSubscription(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        $now = Carbon::now();

        return $user->subscriptions()
            ->where('status', 'active')
            ->where(function ($query) use ($now) {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->exists();
    }

    public function getDailyDownloadLimit(?User $user): int
    {
        if (! $user) {
            return 3;
        }

        $now = Carbon::now();

        $subscription = $user->subscriptions()
            ->with('plan')
            ->where('status', 'active')
            ->where(function ($query) use ($now) {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->latest('starts_at')
            ->first();

        if (! $subscription || ! $subscription->plan) {
            return 3;
        }

        return (int) $subscription->plan->daily_download_limit;
    }
}
