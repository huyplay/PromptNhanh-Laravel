<?php

namespace App\Http\Controllers;

use App\Models\Combo;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, string $slug): RedirectResponse
    {
        $combo = Combo::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'combo_id' => $combo->id],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
                'is_verified_purchase' => $request->user()->downloadLogs()->where('combo_id', $combo->id)->exists(),
            ]
        );

        $combo->update([
            'rating_avg' => (float) $combo->reviews()->avg('rating'),
        ]);

        $request->user()->increment('points', 2);

        return back()->with('success', 'Da gui danh gia cua ban.');
    }
}
