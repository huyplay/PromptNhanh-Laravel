<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Plan;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService) {}

    public function checkout(string $slug, Request $request): RedirectResponse
    {
        $plan = Plan::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $order = $this->paymentService->createOrder($request->user(), $plan);

        return redirect()->route('orders.show', $order->order_code);
    }

    public function show(string $orderCode, Request $request): View
    {
        $order = Order::with('plan')
            ->where('order_code', $orderCode)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return view('pages.order-show', [
            'order' => $order,
        ]);
    }

    public function manualApprove(string $orderCode, Request $request): RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $order = Order::with('plan')
            ->where('order_code', $orderCode)
            ->firstOrFail();

        $this->paymentService->markOrderPaid($order, $request->input('transaction_id'));

        return back()->with('success', 'Don hang da duoc kich hoat va cap goi thanh cong.');
    }
}
