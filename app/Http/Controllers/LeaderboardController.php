<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function index(): View
    {
        $creators = User::query()
            ->whereIn('role', ['creator', 'admin'])
            ->withCount(['combos as approved_combos_count' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->orderByDesc('points')
            ->orderByDesc('approved_combos_count')
            ->limit(20)
            ->get();

        return view('pages.leaderboard', [
            'creators' => $creators,
        ]);
    }
}
