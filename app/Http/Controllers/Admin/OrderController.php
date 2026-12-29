<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query()
            ->with(['user', 'warehouse'])
            ->withCount('items')
            ->latest();

        if ($request->filled('status') && in_array($request->query('status'), ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'], true)) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('channel') && in_array($request->query('channel'), ['online', 'pos'], true)) {
            $query->where('channel', $request->query('channel'));
        }

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim()->toString().'%';
            $query->where(function ($orders) use ($term): void {
                $orders->where('order_number', 'like', $term)
                    ->orWhere('customer_name', 'like', $term)
                    ->orWhere('customer_email', 'like', $term);
            });
        }

        return view('admin.orders.index', [
            'orders' => $query->paginate(20)->withQueryString(),
            'filters' => $request->only(['status', 'channel', 'q']),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items.product', 'warehouse', 'creator', 'stockMovements']);

        return view('admin.orders.show', compact('order'));
    }

    public function invoice(Order $order): View
    {
        $orders = collect([$order->load('items')]);

        return view('admin.orders.print', [
            'orders' => $orders,
            'returnUrl' => route('admin.orders.show', $order),
        ]);
    }

    public function bulkPrint(Request $request): View
    {
        $validated = $request->validate([
            'order_ids' => ['required', 'array', 'min:1', 'max:20'],
            'order_ids.*' => ['required', 'integer', 'distinct', 'exists:orders,id'],
        ]);

        $orders = Order::query()
            ->with('items')
            ->whereKey($validated['order_ids'])
            ->latest()
            ->get();

        return view('admin.orders.print', [
            'orders' => $orders,
            'returnUrl' => route('admin.orders.index'),
        ]);
    }

    public function updateStatus(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'])],
        ]);

        $orders->updateStatus($order, $validated['status'], $request->user());

        return to_route('admin.orders.show', $order)->with('success', 'Order status updated.');
    }
}
