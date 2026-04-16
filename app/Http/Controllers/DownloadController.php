<?php

namespace App\Http\Controllers;

use App\Models\Combo;
use App\Services\DownloadService;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function __construct(
        private readonly DownloadService $downloadService,
        private readonly SubscriptionService $subscriptionService
    ) {}

    public function store(string $slug, Request $request)
    {
        $combo = Combo::with(['prompts.promptVariables'])
            ->where('slug', $slug)
            ->where('status', 'approved')
            ->firstOrFail();

        $this->downloadService->registerDownload($request->user(), $combo, $request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Mo combo thanh cong.',
                'combo' => [
                    'id' => $combo->id,
                    'title' => $combo->title,
                    'slug' => $combo->slug,
                ],
                'prompts' => $combo->prompts->map(fn($prompt) => [
                    'id' => $prompt->id,
                    'title' => $prompt->title,
                    'content' => $prompt->content,
                    'ai_target' => $prompt->ai_target,
                ])->values(),
                'has_active_subscription' => $this->subscriptionService->hasActiveSubscription($request->user()),
            ]);
        }

        session()->put('unlocked_combo_' . $combo->id, true);

        return back()->with('success', 'Mo combo thanh cong. Ban co the copy toan bo prompt.');
    }
}
