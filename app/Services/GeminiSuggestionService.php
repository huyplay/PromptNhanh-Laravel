<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiSuggestionService
{
    /**
     * @param  array<int, array{id:int,name:string}>  $categories
     * @return array{category_id:int|null,tags:array<int,string>}
     */
    public function suggest(string $title, string $description, array $categories): array
    {
        $apiKey = (string) config('services.gemini.api_key');

        if ($apiKey === '') {
            return $this->fallback($title, $description, $categories);
        }

        $model = (string) config('services.gemini.model', 'gemini-1.5-flash');
        $categoryNames = array_map(fn($item) => $item['name'], $categories);

        $prompt = "You are classifying a prompt combo. Return strict JSON with keys: category_name, tags.\n" .
            "Available categories: " . implode(', ', $categoryNames) . "\n" .
            "Title: {$title}\nDescription: {$description}\n" .
            "tags must be an array with maximum 5 short lowercase tags.";

        $response = Http::timeout(15)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                ],
            ]);

        if (!$response->successful()) {
            return $this->fallback($title, $description, $categories);
        }

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text', '');
        $json = is_string($text) ? json_decode($text, true) : null;

        if (!is_array($json)) {
            return $this->fallback($title, $description, $categories);
        }

        $categoryName = strtolower((string) ($json['category_name'] ?? ''));
        $categoryId = null;

        foreach ($categories as $item) {
            if (strtolower($item['name']) === $categoryName) {
                $categoryId = $item['id'];
                break;
            }
        }

        $tags = collect($json['tags'] ?? [])
            ->filter(fn($tag) => is_string($tag) && $tag !== '')
            ->map(fn($tag) => strtolower(trim($tag)))
            ->unique()
            ->take(5)
            ->values()
            ->all();

        if ($categoryId === null && $tags === []) {
            return $this->fallback($title, $description, $categories);
        }

        return [
            'category_id' => $categoryId,
            'tags' => $tags,
        ];
    }

    /**
     * @param  array<int, array{id:int,name:string}>  $categories
     * @return array{category_id:int|null,tags:array<int,string>}
     */
    private function fallback(string $title, string $description, array $categories): array
    {
        $text = strtolower($title . ' ' . $description);

        $dictionary = [
            'marketing' => ['marketing', 'ads', 'brand'],
            'code' => ['code', 'dev', 'programming'],
            'sales' => ['sales', 'ban hang', 'closing'],
            'content' => ['content', 'copywriting', 'social'],
            'education' => ['study', 'learning', 'hoc tap'],
        ];

        $tags = [];

        foreach ($dictionary as $root => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($text, $keyword)) {
                    $tags[] = $root;
                    break;
                }
            }
        }

        $tags = array_values(array_slice(array_unique($tags), 0, 5));

        return [
            'category_id' => $categories[0]['id'] ?? null,
            'tags' => $tags,
        ];
    }
}
