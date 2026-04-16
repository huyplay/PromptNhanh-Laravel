<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Combo;
use Illuminate\Http\Request;

class ExploreController extends Controller
{
    public function index(Request $request)
    {
        $query = Combo::with('category')
            ->where('status', 'approved');

        if ($request->filled('search')) {
            $query->where(function ($builder) use ($request) {
                $builder->where('title', 'like', '%' . $request->string('search') . '%')
                    ->orWhere('description', 'like', '%' . $request->string('search') . '%');
            });
        }

        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->string('difficulty'));
        }

        if ($request->filled('price_type')) {
            $query->where('price_type', $request->string('price_type'));
        }

        if ($request->filled('ai_target')) {
            $target = $request->string('ai_target');
            $query->whereHas('prompts', fn($prompt) => $prompt->where('ai_target', $target)->orWhere('ai_target', 'all'));
        }

        $combos = $query->latest()->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('pages.explore', [
            'combos' => $combos,
            'categories' => $categories,
            'filters' => $request->only(['search', 'difficulty', 'price_type', 'ai_target']),
        ]);
    }

    public function byCategory(string $slug, Request $request)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $combos = Combo::with('category')
            ->where('status', 'approved')
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('pages.category', [
            'category' => $category,
            'combos' => $combos,
            'search' => $request->string('search'),
        ]);
    }
}
