<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Combo;
use App\Models\Prompt;
use App\Services\GeminiAssistantService;
use App\Services\GeminiSuggestionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CreatorController extends Controller
{
    public function __construct(
        private readonly GeminiSuggestionService $geminiSuggestionService,
        private readonly GeminiAssistantService $geminiAssistantService
    ) {}

    public function profile(string $username): View
    {
        $creator = \App\Models\User::where('username', $username)->firstOrFail();

        $followersCount = DB::table('creator_followers')
            ->where('creator_id', $creator->id)
            ->count();

        $isFollowing = Auth::check()
            ? DB::table('creator_followers')
            ->where('creator_id', $creator->id)
            ->where('follower_id', Auth::id())
            ->exists()
            : false;

        $combos = Combo::with('category')
            ->where('user_id', $creator->id)
            ->where('status', 'approved')
            ->latest()
            ->paginate(12);

        return view('pages.creator-profile', [
            'creator' => $creator,
            'combos' => $combos,
            'followersCount' => $followersCount,
            'isFollowing' => $isFollowing,
        ]);
    }

    public function submit(): View
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('dashboard.submit', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'difficulty' => ['required', 'in:beginner,mid,pro'],
            'price_type' => ['required', 'in:free,premium'],
            'prompt_title' => ['required', 'string', 'max:255'],
            'prompt_content' => ['required', 'string', 'max:10000'],
            'ai_target' => ['required', 'in:all,chatgpt,claude,gemini,copilot'],
        ]);

        $slugBase = Str::slug($validated['title']);
        $slug = $slugBase;
        $i = 1;
        while (Combo::where('slug', $slug)->exists()) {
            $i++;
            $slug = $slugBase . '-' . $i;
        }

        $categoryOptions = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name'])
            ->map(fn($category) => ['id' => $category->id, 'name' => $category->name])
            ->all();

        $geminiSuggestion = $this->geminiSuggestionService->suggest(
            $validated['title'],
            $validated['description'],
            $categoryOptions
        );

        $resolvedCategoryId = $geminiSuggestion['category_id'] ?? $validated['category_id'];
        $resolvedTags = $geminiSuggestion['tags'] ?? [];
        $quality = $this->geminiAssistantService->qualityScore(
            $validated['title'],
            $validated['description'],
            $validated['prompt_content']
        );

        $combo = Combo::create([
            'category_id' => $resolvedCategoryId,
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
            'difficulty' => $validated['difficulty'],
            'tags' => $resolvedTags,
            'ai_quality_score' => $quality['score'],
            'ai_quality_summary' => $quality['summary'],
            'ai_meta' => [
                'auto_tags' => $resolvedTags,
                'source' => config('services.gemini.api_key') ? 'gemini' : 'fallback',
            ],
            'status' => 'pending',
            'price_type' => $validated['price_type'],
        ]);

        Prompt::create([
            'combo_id' => $combo->id,
            'title' => $validated['prompt_title'],
            'content' => $validated['prompt_content'],
            'order_index' => 1,
            'ai_target' => $validated['ai_target'],
            'token_estimate' => 0,
        ]);

        if ($request->user()->role === 'user') {
            $request->user()->update(['role' => 'creator']);
        }

        $request->user()->increment('points', 10);

        return redirect()->route('dashboard.my-prompts')
            ->with('success', 'Combo da duoc gui cho admin duyet.');
    }

    public function myPrompts(Request $request): View
    {
        $stats = [
            'total_combos' => Combo::where('user_id', $request->user()->id)->count(),
            'approved_combos' => Combo::where('user_id', $request->user()->id)->where('status', 'approved')->count(),
            'total_downloads' => (int) Combo::where('user_id', $request->user()->id)->sum('download_count'),
            'avg_rating' => round((float) Combo::where('user_id', $request->user()->id)->where('status', 'approved')->avg('rating_avg'), 2),
            'avg_ai_score' => round((float) Combo::where('user_id', $request->user()->id)->avg('ai_quality_score'), 2),
        ];

        $combos = Combo::with('category')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('dashboard.my-prompts', [
            'combos' => $combos,
            'stats' => $stats,
        ]);
    }
}
