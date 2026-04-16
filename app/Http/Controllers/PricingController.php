<?php

namespace App\Http\Controllers;

use App\Models\Plan;

class PricingController extends Controller
{
    public function __invoke()
    {
        $plans = Plan::where('is_active', true)
            ->orderBy('price')
            ->get();

        return view('pages.pricing', [
            'plans' => $plans,
        ]);
    }
}
