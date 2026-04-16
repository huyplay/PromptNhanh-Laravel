<?php

namespace App\Services;

use App\Models\Combo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class GeminiRecommendationService
{
    /**
     * @return Collection<int, Combo>
     */
    public function forCombo(Combo $combo, int $limit = 4): Collection
    {
        $candidateCombos = Combo::query()
            ->where('status', 'approved')
            ->where('id', '!=', $combo->id)
            ->latest()
            ->limit(40)
            ->get(['id', 'slug', 'title', 'category_id']);

        if ($candidateCombos->isEmpty()) {
            return collect();
        }

        $apiKey = (string) config('services.gemini.api_key');

        if ($apiKey === '') {
            return $this->fallback($combo, $limit);
        }

        $model = (string) config('services.gemini.model', 'gemini-1.5-flash');
        $candidateLines = $candidateCombos
            ->map(fn($item) => $item->slug . ' | ' . $item->title)
            ->implode("\n");

        $prompt = "Pick the best related combo slugs for this combo. Return strict JSON: {\"slugs\": [..]}.\n" .
            "Target combo title: {$combo->title}\nDescription: {$combo->description}\n" .
            "Candidates:\n{$candidateLines}\n" .
            "Return at most {$limit} slugs.";

        $response = Http::timeout(15)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'contents' => [[
                    'role' => 'user',
                    'parts' => [['text' => $prompt]],
                ]],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                ],
            ]);

        if (!$response->successful()) {
            return $this->fallback($combo, $limit);
        }

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text', '');
        $json = is_string($text) ? json_decode($text, true) : null;
        $slugs = collect($json['slugs'] ?? [])
            ->filter(fn($slug) => is_string($slug) && $slug !== '')
            ->unique()
            ->take($limit)
            ->values();

        if ($slugs->isEmpty()) {
            return $this->fallback($combo, $limit);
        }

        $orderedSlugs = $slugs->all();

        return Combo::with('category')
            ->whereIn('slug', $orderedSlugs)
            ->where('status', 'approved')
            ->get()
            ->sortBy(fn($item) => array_search($item->slug, $orderedSlugs, true))
            ->values();
    }

    /**
     * @return Collection<int, Combo>
     */
    private function fallback(Combo $combo, int $limit): Collection
    {
        return Combo::with('category')
            ->where('status', 'approved')
            ->where('id', '!=', $combo->id)
            ->where('category_id', $combo->category_id)
            ->latest()
            ->limit($limit)
            ->get();
    }
}
