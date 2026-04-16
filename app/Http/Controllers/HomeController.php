<?php

namespace App\Http\Controllers;

use App\Models\Combo;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function __invoke()
    {
        try {
            $featuredCombos = Combo::with('category')
                ->where('status', 'approved')
                ->where('is_featured', true)
                ->latest()
                ->limit(6)
                ->get();

            $latestCombos = Combo::with('category')
                ->where('status', 'approved')
                ->latest()
                ->limit(8)
                ->get();
        } catch (QueryException) {
            $featuredCombos = new Collection();
            $latestCombos = new Collection();
        }

        return view('pages.home', [
            'featuredCombos' => $featuredCombos,
            'latestCombos' => $latestCombos,
        ]);
    }
}
