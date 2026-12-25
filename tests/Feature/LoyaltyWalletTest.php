<?php

namespace Tests\Feature;

use App\Models\LoyaltyCoinTransaction;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\LoyaltyWalletService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoyaltyWalletTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_configure_coin_earning_and_shipping_redemption_rates(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'name' => 'OriLove',
                'coin_earning_purchase_amount' => '250.00',
                'coin_earning_coins' => 15,
                'coin_redemption_coins' => 20,
                'coin_redemption_amount' => '2.00',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('settings', [
            'name' => 'OriLove',
            'coin_earning_purchase_amount' => '250.00',
            'coin_earning_coins' => 15,
            'coin_redemption_coins' => 20,
            'coin_redemption_amount' => '2.00',
        ]);
    }

    public function test_checkout_redeems_customer_coins_against_shipping_only(): void
    {
        $customer = User::factory()->create(['role' => 'user']);
        $warehouse = Warehouse::factory()->create(['is_default' => true]);
        $product = Product::factory()->create(['regular_price' => '80.00']);
        $warehouse->products()->attach($product, ['quantity' => 2, 'reorder_level' => 1]);
        LoyaltyCoinTransaction::factory()->create([
            'user_id' => $customer->id,
            'coins_delta' => 10,
            'balance_after' => 10,
        ]);

        $response = $this->actingAs($customer)
            ->withSession([
                'cart' => [
                    'item-'.$product->id => [
                        'product_id' => $product->id,
                        'quantity' => 1,
                        'options' => [],
                    ],
                ],
            ])->post(route('checkout.store'), [
                'customer_name' => 'Test Customer',
                'customer_email' => 'customer@example.com',
                'customer_phone' => '+8801700000000',
                'shipping_address' => '1 Example Street',
                'shipping_city' => 'Dhaka',
                'shipping_postal_code' => '1200',
                'shipping_country' => 'Bangladesh',
                'payment_method' => 'cod',
                'coins_to_redeem' => 10,
            ]);

        $order = Order::query()->firstOrFail();

        $response->assertRedirect(route('orders.confirmation', $order->confirmation_token));
        $this->assertSame('12.00', $order->shipping);
        $this->assertSame('1.00', $order->shipping_discount);
        $this->assertSame('91.00', $order->total);
        $this->assertSame(0, app(LoyaltyWalletService::class)->balance($customer));
        $this->assertDatabaseHas('loyalty_coin_transactions', [
            'order_id' => $order->id,
            'type' => 'redeemed',
            'coins_delta' => -10,
        ]);
    }

    public function test_checkout_rejects_coin_redemption_above_the_shipping_charge(): void
    {
        $customer = User::factory()->create(['role' => 'user']);
        $warehouse = Warehouse::factory()->create(['is_default' => true]);
        $product = Product::factory()->create(['regular_price' => '80.00']);
        $warehouse->products()->attach($product, ['quantity' => 2, 'reorder_level' => 1]);
        LoyaltyCoinTransaction::factory()->create([
            'user_id' => $customer->id,
            'coins_delta' => 200,
            'balance_after' => 200,
        ]);

        $this->actingAs($customer)
            ->withSession([
                'cart' => [
                    'item-'.$product->id => [
                        'product_id' => $product->id,
                        'quantity' => 1,
                        'options' => [],
                    ],
                ],
            ])->from(route('checkout'))->post(route('checkout.store'), [
                'customer_name' => 'Test Customer',
                'customer_email' => 'customer@example.com',
                'customer_phone' => '+8801700000000',
                'shipping_address' => '1 Example Street',
                'shipping_city' => 'Dhaka',
                'shipping_postal_code' => '1200',
                'shipping_country' => 'Bangladesh',
                'payment_method' => 'cod',
                'coins_to_redeem' => 121,
            ])
            ->assertRedirect(route('checkout'))
            ->assertSessionHasErrors('coins_to_redeem');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(200, app(LoyaltyWalletService::class)->balance($customer));
    }

    public function test_delivery_awards_coins_and_refunds_reverse_earned_and_restore_redeemed_coins(): void
    {
        $customer = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $deliveredOrder = Order::factory()->create([
            'user_id' => $customer->id,
            'subtotal' => '250.00',
            'status' => 'pending',
        ]);
        $orders = app(OrderService::class);
        $wallet = app(LoyaltyWalletService::class);

        $orders->updateStatus($deliveredOrder, 'delivered', $admin);
        $this->assertSame(25, $wallet->balance($customer));

        $redeemedOrder = Order::factory()->create([
            'user_id' => $customer->id,
            'status' => 'confirmed',
            'channel' => 'pos',
            'payment_status' => 'paid',
            'shipping' => '12.00',
        ]);
        DB::transaction(fn (): int => $wallet->redeemForOrder($customer, $redeemedOrder, 20));
        $this->assertSame(5, $wallet->balance($customer));

        $orders->updateStatus($deliveredOrder, 'refunded', $admin);
        $this->assertSame(-20, $wallet->balance($customer));

        $orders->updateStatus($redeemedOrder, 'refunded', $admin);
        $this->assertSame(0, $wallet->balance($customer));
        $this->assertDatabaseHas('loyalty_coin_transactions', [
            'order_id' => $deliveredOrder->id,
            'type' => 'earned_reversed',
            'coins_delta' => -25,
        ]);
        $this->assertDatabaseHas('loyalty_coin_transactions', [
            'order_id' => $redeemedOrder->id,
            'type' => 'redeemed_refunded',
            'coins_delta' => 20,
        ]);
    }
}
