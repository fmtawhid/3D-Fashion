<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOnlineOrderRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\CouponService;
use App\Services\LoyaltyWalletService;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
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

    public function previewCoupon(Request $request, CartService $cartService, CouponService $coupons): JsonResponse
    {
        $validated = $request->validate([
            'coupon_code' => ['required', 'string', 'max:50', 'regex:/\A[A-Za-z0-9_-]+\z/'],
        ]);
        $lines = $cartService->lines();

        if ($lines === []) {
            throw ValidationException::withMessages([
                'coupon_code' => 'Add a product to your bag before using a coupon.',
            ]);
        }

        $coupon = $coupons->findUsable($validated['coupon_code']);
        $totals = $cartService->totals($lines);
        $subtotalCents = (int) round((float) $totals['subtotal'] * 100);

        return response()->json([
            'code' => $coupon->code,
            'discount_percent' => $coupon->discount_percent,
            'discount_cents' => $coupons->discountCents($coupon, $subtotalCents),
        ]);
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
        $couponCode = $validated['coupon_code'] ?? null;
        unset($validated['coins_to_redeem'], $validated['coupon_code']);

        $order = $orders->createOnline(
            $validated,
            $items,
            $request->user(),
            $coinsToRedeem,
            $couponCode,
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
