<?php

namespace App\Http\Controllers;

use App\Models\DownloadLog;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function library(Request $request): View
    {
        $logs = DownloadLog::with('combo.category')
            ->where('user_id', $request->user()->id)
            ->latest('downloaded_at')
            ->paginate(15);

        return view('dashboard.library', [
            'logs' => $logs,
        ]);
    }

    public function subscription(Request $request): View
    {
        $subscriptions = $request->user()->subscriptions()
            ->with('plan')
            ->latest('starts_at')
            ->paginate(10);

        $orders = Order::with('plan')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('dashboard.subscription', [
            'subscriptions' => $subscriptions,
            'orders' => $orders,
        ]);
    }
}
