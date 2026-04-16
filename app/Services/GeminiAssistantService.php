<?php

namespace App\Services;

use App\Models\Combo;
use Illuminate\Support\Facades\Http;

class GeminiAssistantService
{
    /**
     * @return array{score:float,summary:string}
     */
    public function qualityScore(string $title, string $description, string $promptContent): array
    {
        $apiKey = (string) config('services.gemini.api_key');

        if ($apiKey === '') {
            return $this->qualityFallback($title, $description, $promptContent);
        }

        $model = (string) config('services.gemini.model', 'gemini-1.5-flash');
        $prompt = "Evaluate prompt quality from 0 to 10 and return strict JSON with keys: score, summary.\n" .
            "Title: {$title}\nDescription: {$description}\nPrompt: {$promptContent}";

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
            return $this->qualityFallback($title, $description, $promptContent);
        }

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text', '');
        $json = is_string($text) ? json_decode($text, true) : null;

        if (!is_array($json)) {
            return $this->qualityFallback($title, $description, $promptContent);
        }

        $score = max(0, min(10, (float) ($json['score'] ?? 0)));
        $summary = trim((string) ($json['summary'] ?? 'No summary'));

        return [
            'score' => round($score, 1),
            'summary' => $summary !== '' ? $summary : 'No summary',
        ];
    }

    /**
     * @return array<int, array{title:string,slug:string,description:string,difficulty:string,price_type:string,category:string|null}>
     */
    public function suggestCombosByNeed(string $need, int $limit = 6): array
    {
        $apiKey = (string) config('services.gemini.api_key');

        $candidates = Combo::query()
            ->with('category')
            ->where('status', 'approved')
            ->latest()
            ->limit(50)
            ->get(['id', 'category_id', 'title', 'slug', 'description', 'difficulty', 'price_type']);

        if ($candidates->isEmpty()) {
            return [];
        }

        if ($apiKey === '') {
            return $this->askFallback($need, $limit);
        }

        $model = (string) config('services.gemini.model', 'gemini-1.5-flash');
        $candidateLines = $candidates->map(fn($c) => $c->slug . ' | ' . $c->title . ' | ' . $c->description)->implode("\n");

        $prompt = "User need: {$need}. Pick best matching combo slugs. Return strict JSON: {\"slugs\":[...]} with max {$limit} items.\nCandidates:\n{$candidateLines}";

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
            return $this->askFallback($need, $limit);
        }

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text', '');
        $json = is_string($text) ? json_decode($text, true) : null;
        $slugs = collect($json['slugs'] ?? [])->filter(fn($s) => is_string($s) && $s !== '')->take($limit)->values()->all();

        if ($slugs === []) {
            return $this->askFallback($need, $limit);
        }

        return Combo::query()
            ->with('category')
            ->where('status', 'approved')
            ->whereIn('slug', $slugs)
            ->get()
            ->map(fn(Combo $combo) => [
                'title' => $combo->title,
                'slug' => $combo->slug,
                'description' => $combo->description,
                'difficulty' => $combo->difficulty,
                'price_type' => $combo->price_type,
                'category' => $combo->category?->name,
            ])
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $variables
     * @return array{rendered:string,used_variables:array<string,string>}
     */
    public function smartFill(string $template, array $variables, string $context = ''): array
    {
        $filled = $template;
        $used = [];

        foreach ($variables as $key => $value) {
            if (!is_scalar($value) || trim((string) $value) === '') {
                $candidate = $this->extractValueFromContext((string) $key, $context);
                if ($candidate !== null) {
                    $value = $candidate;
                } else {
                    continue;
                }
            }

            $textValue = trim((string) $value);
            $filled = str_replace('{{' . $key . '}}', $textValue, $filled);
            $used[(string) $key] = $textValue;
        }

        return [
            'rendered' => $filled,
            'used_variables' => $used,
        ];
    }

    /**
     * @return array<int, array{title:string,slug:string,description:string,difficulty:string,price_type:string,category:string|null}>
     */
    private function askFallback(string $need, int $limit): array
    {
        $needle = trim($need);

        return Combo::query()
            ->with('category')
            ->where('status', 'approved')
            ->where(function ($q) use ($needle) {
                $q->where('title', 'like', '%' . $needle . '%')
                    ->orWhere('description', 'like', '%' . $needle . '%');
            })
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn(Combo $combo) => [
                'title' => $combo->title,
                'slug' => $combo->slug,
                'description' => $combo->description,
                'difficulty' => $combo->difficulty,
                'price_type' => $combo->price_type,
                'category' => $combo->category?->name,
            ])
            ->values()
            ->all();
    }

    /**
     * @return array{score:float,summary:string}
     */
    private function qualityFallback(string $title, string $description, string $promptContent): array
    {
        $base = 4.5;
        $base += strlen($title) >= 12 ? 1 : 0;
        $base += strlen($description) >= 80 ? 1.5 : 0;
        $base += strlen($promptContent) >= 120 ? 2 : 0;

        return [
            'score' => round(min(10, $base), 1),
            'summary' => 'Fallback scoring based on content richness and clarity.',
        ];
    }

    private function extractValueFromContext(string $key, string $context): ?string
    {
        if (trim($context) === '') {
            return null;
        }

        $pattern = '/(?:^|\n)\s*' . preg_quote($key, '/') . '\s*:\s*(.+)\s*(?:\n|$)/i';

        if (preg_match($pattern, $context, $matches) === 1) {
            return trim($matches[1]);
        }

        return null;
    }
}
