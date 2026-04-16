<?php

namespace App\Http\Controllers;

use App\Models\Combo;
use App\Services\GeminiRecommendationService;
use App\Services\SubscriptionService;

class ComboController extends Controller
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService,
        private readonly GeminiRecommendationService $geminiRecommendationService
    ) {}

    public function show(string $slug)
    {
        $combo = Combo::with(['category', 'prompts.promptVariables'])
            ->where('slug', $slug)
            ->where('status', 'approved')
            ->firstOrFail();

        $hasSubscription = $this->subscriptionService->hasActiveSubscription(request()->user());
        $isUnlockedFromSession = session()->get('unlocked_combo_' . $combo->id, false);
        $isUnlocked = $combo->price_type === 'free' || $hasSubscription || $isUnlockedFromSession;

        $visiblePrompts = $isUnlocked ? $combo->prompts : $combo->prompts->take(2);

        $relatedCombos = Combo::with('category')
            ->where('category_id', $combo->category_id)
            ->where('id', '!=', $combo->id)
            ->where('status', 'approved')
            ->latest()
            ->limit(4)
            ->get();

        $aiSuggestedCombos = $this->geminiRecommendationService->forCombo($combo, 4);

        return view('pages.combo-detail', [
            'combo' => $combo,
            'previewPrompts' => $visiblePrompts,
            'isUnlocked' => $isUnlocked,
            'relatedCombos' => $relatedCombos,
            'aiSuggestedCombos' => $aiSuggestedCombos,
        ]);
    }
}
