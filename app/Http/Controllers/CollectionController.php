<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Combo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CollectionController extends Controller
{
    public function index(Request $request): View
    {
        $collections = Collection::with('combos.category')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return view('dashboard.collections', [
            'collections' => $collections,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        Collection::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'is_public' => (bool) ($validated['is_public'] ?? false),
        ]);

        return back()->with('success', 'Da tao collection moi.');
    }

    public function toggleCombo(Request $request, string $slug): RedirectResponse
    {
        $combo = Combo::where('slug', $slug)->firstOrFail();

        $collection = Collection::firstOrCreate(
            ['user_id' => $request->user()->id, 'name' => 'Yeu thich'],
            ['is_public' => false]
        );

        if ($collection->combos()->where('combo_id', $combo->id)->exists()) {
            $collection->combos()->detach($combo->id);
            return back()->with('success', 'Da bo combo khoi collection.');
        }

        $collection->combos()->attach($combo->id);

        return back()->with('success', 'Da luu combo vao collection.');
    }
}
