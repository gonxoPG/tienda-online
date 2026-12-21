<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('orders.index', [
            'orders' => $orders,
        ]);
    }

    public function store(Request $request, OrderService $orderService): RedirectResponse
    {
        $order = $orderService->createFromCart($request->user());

        return redirect()
            ->route('orders.show', $order)
            ->with('status', "Pedido #{$order->id} creado en estado pendiente.");
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load('items.product');

        return view('orders.show', [
            'order' => $order,
        ]);
    }

    public function cancel(Order $order, OrderService $orderService): RedirectResponse
    {
        Gate::authorize('cancel', $order);

        $orderService->cancel($order);

        return redirect()
            ->route('orders.show', $order)
            ->with('status', "Pedido #{$order->id} cancelado y stock restaurado.");
    }
}
