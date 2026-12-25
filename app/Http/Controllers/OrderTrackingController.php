<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    public function show(Request $request): View
    {
        $validated = $request->validate([
            'order_number' => ['nullable', 'string', 'max:64'],
        ]);
        $orderNumber = strtoupper(trim($validated['order_number'] ?? ''));
        $searched = $orderNumber !== '';

        $order = $searched
            ? Order::query()
                ->where('order_number', $orderNumber)
                ->first(['order_number', 'status', 'created_at'])
            : null;
        $steps = [
            ['status' => 'pending', 'label' => 'Order placed'],
            ['status' => 'confirmed', 'label' => 'Confirmed'],
            ['status' => 'processing', 'label' => 'Processing'],
            ['status' => 'shipped', 'label' => 'Shipped'],
            ['status' => 'delivered', 'label' => 'Delivered'],
        ];
        $statusLabels = [
            'pending' => 'Order received',
            'confirmed' => 'Confirmed',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            'refunded' => 'Refunded',
        ];
        $progressIndex = null;

        if ($order !== null && ! in_array($order->status, ['cancelled', 'refunded'], true)) {
            $stepIndex = array_search($order->status, array_column($steps, 'status'), true);
            $progressIndex = is_int($stepIndex) ? $stepIndex : null;
        }

        $progressPercent = $progressIndex === null
            ? 0
            : (int) round($progressIndex / (count($steps) - 1) * 100);
        $statusLabel = $order === null
            ? null
            : ($statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)));

        return view('templates.order-tracking', compact(
            'orderNumber',
            'searched',
            'order',
            'steps',
            'statusLabel',
            'progressIndex',
            'progressPercent',
        ));
    }
}
