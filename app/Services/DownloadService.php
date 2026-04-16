<?php

namespace App\Services;

use App\Models\Combo;
use App\Models\DownloadLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class DownloadService
{
    public function getDailyUsage(?User $user, Request $request): int
    {
        return (int) $this->cacheStore()->get($this->usageKey($user, $request), 0);
    }

    public function hasRemainingDownloads(?User $user, Request $request, int $limit): bool
    {
        return $this->getDailyUsage($user, $request) < $limit;
    }

    public function registerDownload(?User $user, Combo $combo, Request $request): void
    {
        $key = $this->usageKey($user, $request);
        $expiresAt = Carbon::tomorrow();

        $store = $this->cacheStore();
        if (! $store->has($key)) {
            $store->put($key, 0, $expiresAt);
        }

        $store->increment($key);

        if ($user) {
            DownloadLog::create([
                'user_id' => $user->id,
                'combo_id' => $combo->id,
                'downloaded_at' => Carbon::now(),
            ]);
        }

        $combo->increment('download_count');
    }

    private function usageKey(?User $user, Request $request): string
    {
        $date = Carbon::today()->toDateString();

        if ($user) {
            return "download_limit:user:{$user->id}:{$date}";
        }

        $ip = $request->ip() ?: 'guest';
        return "download_limit:guest:{$ip}:{$date}";
    }

    private function cacheStore()
    {
        try {
            return Cache::store('redis');
        } catch (\Throwable) {
            return Cache::store();
        }
    }
}
