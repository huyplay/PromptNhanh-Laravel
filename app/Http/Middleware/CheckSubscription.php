<?php

namespace App\Http\Middleware;

use App\Models\Combo;
use App\Services\SubscriptionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    public function __construct(private readonly SubscriptionService $subscriptionService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $slug = (string) $request->route('slug');

        $combo = Combo::query()
            ->where('slug', $slug)
            ->where('status', 'approved')
            ->first();

        if (! $combo) {
            abort(404);
        }

        if ($combo->price_type === 'free') {
            return $next($request);
        }

        if (! $this->subscriptionService->hasActiveSubscription($request->user())) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Goi hien tai khong co quyen mo combo premium.'], 403);
            }

            return redirect()
                ->route('pricing')
                ->with('error', 'Ban can goi dang hoat dong de mo combo premium.');
        }

        return $next($request);
    }
}
