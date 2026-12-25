<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOnlineOrderRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\LoyaltyWalletService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(CartService $cartService, LoyaltyWalletService $wallet): View|RedirectResponse
    {
        $lines = $cartService->lines();

        if ($lines === []) {
            return to_route('cart')->with('error', 'Add a product to your bag before checking out.');
        }

        $totals = $cartService->totals($lines);
        $customer = auth()->user();
        $coinSummary = $customer?->role === 'user'
            ? $wallet->checkoutSummary(
                $customer,
                (int) round((float) $totals['shipping'] * 100),
                filter_var(old('coins_to_redeem', 0), FILTER_VALIDATE_INT) ?: 0,
            )
            : null;

        return view('templates.checkout', compact('lines', 'totals', 'customer', 'coinSummary'));
    }

    public function store(StoreOnlineOrderRequest $request, OrderService $orders): RedirectResponse
    {
        $cart = session('cart', []);

        if ($cart === []) {
            return to_route('cart')->with('error', 'Your bag is empty.');
        }

        $items = array_map(
            fn (array $item): array => [
                'product_id' => (int) $item['product_id'],
                'quantity' => (int) $item['quantity'],
                'options' => (array) ($item['options'] ?? []),
            ],
            array_values($cart),
        );
        $validated = $request->validated();
        $coinsToRedeem = (int) ($validated['coins_to_redeem'] ?? 0);
        unset($validated['coins_to_redeem']);

        $order = $orders->createOnline(
            $validated,
            $items,
            $request->user(),
            $coinsToRedeem,
        );
        session()->forget('cart');

        return to_route('orders.confirmation', $order->confirmation_token);
    }

    public function confirmation(string $token): View
    {
        $order = Order::query()
            ->where('confirmation_token', $token)
            ->with('items')
            ->firstOrFail();

        return view('templates.order-success', compact('order'));
    }
}
