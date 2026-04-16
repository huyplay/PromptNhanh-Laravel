<?php

namespace App\Http\Controllers;

use App\Models\Combo;
use App\Services\GeminiAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExtensionApiController extends Controller
{
    public function __construct(private readonly GeminiAssistantService $geminiAssistantService) {}

    public function search(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        $combos = Combo::query()
            ->with('category')
            ->where('status', 'approved')
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($inner) use ($query) {
                    $inner->where('title', 'like', '%' . $query . '%')
                        ->orWhere('description', 'like', '%' . $query . '%');
                });
            })
            ->latest()
            ->limit(20)
            ->get();

        return response()->json([
            'data' => $combos->map(fn(Combo $combo) => [
                'title' => $combo->title,
                'slug' => $combo->slug,
                'description' => $combo->description,
                'difficulty' => $combo->difficulty,
                'price_type' => $combo->price_type,
                'category' => $combo->category?->name,
            ]),
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $combo = Combo::query()
            ->with(['category', 'prompts.promptVariables'])
            ->where('slug', $slug)
            ->where('status', 'approved')
            ->firstOrFail();

        return response()->json([
            'data' => [
                'title' => $combo->title,
                'slug' => $combo->slug,
                'description' => $combo->description,
                'category' => $combo->category?->name,
                'prompts' => $combo->prompts->map(function ($prompt) {
                    return [
                        'title' => $prompt->title,
                        'content' => $prompt->content,
                        'variables' => $prompt->promptVariables->map(fn($var) => [
                            'key' => $var->key,
                            'label' => $var->label,
                            'placeholder' => $var->placeholder,
                            'type' => $var->type,
                            'options' => $var->options,
                        ]),
                    ];
                }),
            ],
        ]);
    }

    public function fillVariables(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'template' => ['required', 'string', 'max:20000'],
            'variables' => ['required', 'array'],
        ]);

        $rendered = (string) $validated['template'];

        foreach ($validated['variables'] as $key => $value) {
            if (!is_scalar($value)) {
                continue;
            }

            $rendered = str_replace('{{' . $key . '}}', (string) $value, $rendered);
        }

        return response()->json([
            'data' => [
                'rendered' => $rendered,
            ],
        ]);
    }

    public function smartFill(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'template' => ['required', 'string', 'max:20000'],
            'variables' => ['required', 'array'],
            'context' => ['nullable', 'string', 'max:8000'],
        ]);

        $result = $this->geminiAssistantService->smartFill(
            $validated['template'],
            $validated['variables'],
            (string) ($validated['context'] ?? '')
        );

        return response()->json(['data' => $result]);
    }

    public function askAi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'need' => ['required', 'string', 'max:1500'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $items = $this->geminiAssistantService->suggestCombosByNeed(
            $validated['need'],
            (int) ($validated['limit'] ?? 6)
        );

        return response()->json(['data' => $items]);
    }

    public function qualityScore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'prompt_content' => ['required', 'string', 'max:20000'],
        ]);

        $score = $this->geminiAssistantService->qualityScore(
            $validated['title'],
            $validated['description'],
            $validated['prompt_content']
        );

        return response()->json(['data' => $score]);
    }
}
