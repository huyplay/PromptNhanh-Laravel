<?php

namespace App\Http\Middleware;

use App\Services\DownloadService;
use App\Services\SubscriptionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDailyDownloadLimit
{
    public function __construct(
        private readonly DownloadService $downloadService,
        private readonly SubscriptionService $subscriptionService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $limit = $this->subscriptionService->getDailyDownloadLimit($request->user());

        if (! $this->downloadService->hasRemainingDownloads($request->user(), $request, $limit)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Ban da het luot mo combo trong ngay.'], 429);
            }

            return back()->with('error', 'Ban da het luot mo combo trong ngay.');
        }

        return $next($request);
    }
}
