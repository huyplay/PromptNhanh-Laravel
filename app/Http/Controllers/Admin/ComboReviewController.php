<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Combo;
use App\Notifications\ComboStatusUpdatedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComboReviewController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $pendingCombos = Combo::with(['category', 'user', 'prompts'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        return view('admin.combos', [
            'pendingCombos' => $pendingCombos,
        ]);
    }

    public function updateStatus(Request $request, int $comboId): RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected,pending'],
        ]);

        $combo = Combo::findOrFail($comboId);
        $combo->update(['status' => $validated['status']]);

        $combo->loadMissing('user');
        $combo->user?->notify(new ComboStatusUpdatedNotification($combo, $validated['status']));

        return back()->with('success', 'Da cap nhat trang thai combo.');
    }
}
