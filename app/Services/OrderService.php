<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Notifications\OrderCreatedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class OrderService
{
    public function __construct(
        private InventoryService $inventory,
        private LoyaltyWalletService $wallet,
        private CouponService $coupons,
    ) {}

    /**
     * @param  array<int, array{product_id: int, quantity: int, options?: array<string, mixed>}>  $items
     * @param  array<string, mixed>  $customer
     */
    public function createOnline(
        array $customer,
        array $items,
        ?User $user,
        int $coinsToRedeem = 0,
        ?string $couponCode = null,
    ): Order {
        $order = DB::transaction(function () use ($customer, $items, $user, $coinsToRedeem, $couponCode): Order {
            $warehouse = Warehouse::query()
                ->where('is_default', true)
                ->lockForUpdate()
                ->firstOrFail();
            $coupon = $couponCode === null || trim($couponCode) === ''
                ? null
                : $this->coupons->findUsable($couponCode, true);
            $orderItems = $this->loadOrderItems($items);
            $subtotal = array_sum(array_column($orderItems, 'line_total_cents'));
            $couponDiscount = $coupon === null ? 0 : $this->coupons->discountCents($coupon, $subtotal);
            $shipping = $subtotal >= 15000 || $subtotal === 0 ? 0 : 1200;

            $order = Order::query()->create([
                'user_id' => $user?->id,
                'warehouse_id' => $warehouse->id,
                'order_number' => $this->nextOrderNumber(),
                'confirmation_token' => Str::uuid()->toString(),
                'channel' => 'online',
                'status' => 'pending',
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'customer_name' => $customer['customer_name'],
                'customer_email' => $customer['customer_email'],
                'customer_phone' => $customer['customer_phone'],
                'shipping_address' => $customer['shipping_address'],
                'shipping_city' => $customer['shipping_city'],
                'shipping_postal_code' => $customer['shipping_postal_code'],
                'shipping_country' => $customer['shipping_country'],
                'subtotal' => $this->amount($subtotal),
                'discount' => $this->amount($couponDiscount),
                'tax' => '0.00',
                'shipping' => $this->amount($shipping),
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'coupon_discount_percent' => $coupon?->discount_percent,
                'shipping_discount' => '0.00',
                'total' => $this->amount($subtotal - $couponDiscount + $shipping),
                'notes' => $customer['notes'] ?? null,
            ]);

            if ($coinsToRedeem > 0) {
                if ($user === null) {
                    throw ValidationException::withMessages([
                        'coins_to_redeem' => 'Sign in to redeem loyalty coins.',
                    ]);
                }

                $shippingDiscount = $this->wallet->redeemForOrder($user, $order, $coinsToRedeem);
                $order->update([
                    'shipping_discount' => $this->amount($shippingDiscount),
                    'total' => $this->amount($subtotal - $couponDiscount + $shipping - $shippingDiscount),
                ]);
            }

            $this->saveOrderItems($order, $warehouse, $orderItems, $user);

            return $order;
        });

        User::query()
            ->where('role', 'admin')
            ->get()
            ->each(function (User $admin) use ($order): void {
                $admin->notify(new OrderCreatedNotification($order));
            });

        return $order;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createPos(array $data, User $cashier): Order
    {
        return DB::transaction(function () use ($data, $cashier): Order {
            $warehouse = Warehouse::query()->lockForUpdate()->findOrFail($data['warehouse_id']);
            $orderItems = $this->loadOrderItems($data['items']);
            $subtotal = array_sum(array_column($orderItems, 'line_total_cents'));
            $discount = $this->cents($data['discount_amount'] ?? 0);

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount_amount' => 'Discount cannot exceed the order subtotal.',
                ]);
            }

            $taxRate = (float) ($data['tax_rate'] ?? 0);
            $tax = (int) round(($subtotal - $discount) * $taxRate / 100);
            $total = $subtotal - $discount + $tax;
            $customer = isset($data['customer_user_id'])
                ? User::query()->where('role', 'user')->findOrFail($data['customer_user_id'])
                : null;

            $order = Order::query()->create([
                'user_id' => $customer?->id,
                'warehouse_id' => $warehouse->id,
                'created_by' => $cashier->id,
                'order_number' => $this->nextOrderNumber(),
                'confirmation_token' => Str::uuid()->toString(),
                'channel' => 'pos',
                'status' => 'confirmed',
                'payment_method' => $data['payment_method'],
                'payment_status' => 'paid',
                'customer_name' => $customer?->name ?? $data['customer_name'] ?? 'Walk-in Customer',
                'customer_email' => $customer?->email ?? $data['customer_email'] ?? 'walkin@orilove.local',
                'customer_phone' => $customer ? null : ($data['customer_phone'] ?? null),
                'shipping_address' => 'In-store sale',
                'shipping_city' => 'In-store',
                'shipping_postal_code' => '-',
                'shipping_country' => 'Bangladesh',
                'subtotal' => $this->amount($subtotal),
                'discount' => $this->amount($discount),
                'tax' => $this->amount($tax),
                'shipping' => '0.00',
                'total' => $this->amount($total),
                'notes' => $data['notes'] ?? null,
            ]);

            $this->saveOrderItems($order, $warehouse, $orderItems, $cashier);
            $this->wallet->earnForOrder($order);

            return $order;
        });
    }

    public function updateStatus(Order $order, string $status, User $user): Order
    {
        return DB::transaction(function () use ($order, $status, $user): Order {
            $lockedOrder = Order::query()
                ->with(['items.product', 'warehouse'])
                ->lockForUpdate()
                ->findOrFail($order->id);

            if (! in_array($status, ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'], true)) {
                throw ValidationException::withMessages(['status' => 'Choose a valid order status.']);
            }

            if (in_array($lockedOrder->status, ['cancelled', 'refunded'], true) && $lockedOrder->status !== $status) {
                throw ValidationException::withMessages([
                    'status' => 'Cancelled or refunded orders cannot be changed.',
                ]);
            }

            if ($lockedOrder->status === $status) {
                return $lockedOrder;
            }

            if ($lockedOrder->status === 'delivered' && $status !== 'refunded') {
                throw ValidationException::withMessages([
                    'status' => 'Delivered orders can only be refunded.',
                ]);
            }

            if ($status === 'refunded' && ! in_array($lockedOrder->status, ['confirmed', 'processing', 'shipped', 'delivered'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Only confirmed or fulfilled orders can be refunded.',
                ]);
            }

            if ($status === 'cancelled') {
                foreach ($lockedOrder->items as $item) {
                    $this->inventory->increase(
                        $item->product,
                        $lockedOrder->warehouse,
                        $item->quantity,
                        'return',
                        $lockedOrder,
                        $user,
                        'Stock returned after order cancellation.',
                    );
                }

                $this->wallet->refundOrder($lockedOrder);
            }

            $lockedOrder->update(['status' => $status]);

            if ($status === 'delivered') {
                $this->wallet->earnForOrder($lockedOrder);
            } elseif ($status === 'refunded') {
                $this->wallet->refundOrder($lockedOrder);
            }

            return $lockedOrder;
        });
    }

    /**
     * @param  array<int, array{product_id: int, quantity: int, options?: array<string, mixed>}>  $items
     * @return array<int, array{product: Product, quantity: int, options: array<string, mixed>, unit_price_cents: int, line_total_cents: int}>
     */
    private function loadOrderItems(array $items): array
    {
        $normalized = collect($items)
            ->map(fn (array $item): array => [
                'product_id' => (int) $item['product_id'],
                'quantity' => (int) $item['quantity'],
                'options' => (array) ($item['options'] ?? []),
            ])
            ->sortBy('product_id')
            ->values();

        return $normalized->map(function (array $item): array {
            $product = Product::query()->lockForUpdate()->findOrFail($item['product_id']);

            if ($product->status !== 'active') {
                throw ValidationException::withMessages([
                    'items' => "{$product->name} is not available for sale.",
                ]);
            }

            $unitPrice = $this->cents($product->currentPrice());

            return [
                'product' => $product,
                'quantity' => $item['quantity'],
                'options' => $item['options'],
                'unit_price_cents' => $unitPrice,
                'line_total_cents' => $unitPrice * $item['quantity'],
            ];
        })->all();
    }

    /**
     * @param  array<int, array{product: Product, quantity: int, options: array<string, mixed>, unit_price_cents: int, line_total_cents: int}>  $orderItems
     */
    private function saveOrderItems(Order $order, Warehouse $warehouse, array $orderItems, ?User $user): void
    {
        foreach ($orderItems as $item) {
            $this->inventory->decrease(
                $item['product'],
                $warehouse,
                $item['quantity'],
                'sale',
                $order,
                $user,
            );

            $order->items()->create([
                'product_id' => $item['product']->id,
                'product_name' => $item['product']->name,
                'product_sku' => $item['product']->sku,
                'quantity' => $item['quantity'],
                'unit_price' => $this->amount($item['unit_price_cents']),
                'line_total' => $this->amount($item['line_total_cents']),
                'options' => $item['options'],
            ]);
        }
    }

    private function cents(string|int|float|null $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    private function amount(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }

    private function nextOrderNumber(): string
    {
        $sequence = DB::table('order_number_sequences')
            ->where('name', 'orders')
            ->lockForUpdate()
            ->first();

        if ($sequence === null) {
            throw new RuntimeException('The order number sequence has not been initialized.');
        }

        $nextNumber = (int) $sequence->last_number + 1;

        DB::table('order_number_sequences')
            ->where('name', 'orders')
            ->update(['last_number' => $nextNumber]);

        return 'OD'.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
