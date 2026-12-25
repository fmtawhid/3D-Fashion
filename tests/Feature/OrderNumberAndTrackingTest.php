<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderNumberAndTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_online_and_pos_orders_share_an_incrementing_order_number_sequence(): void
    {
        $warehouse = Warehouse::factory()->create(['is_default' => true]);
        $product = Product::factory()->create();
        $warehouse->products()->attach($product, ['quantity' => 3, 'reorder_level' => 1]);
        $cashier = User::factory()->create(['role' => 'admin']);
        $orders = app(OrderService::class);

        $onlineOrder = $orders->createOnline([
            'customer_name' => 'Test Customer',
            'customer_email' => 'customer@example.com',
            'customer_phone' => '+8801700000000',
            'shipping_address' => '1 Example Street',
            'shipping_city' => 'Dhaka',
            'shipping_postal_code' => '1200',
            'shipping_country' => 'Bangladesh',
        ], [
            ['product_id' => $product->id, 'quantity' => 1],
        ], null);
        $posOrder = $orders->createPos([
            'warehouse_id' => $warehouse->id,
            'payment_method' => 'cash',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ], $cashier);

        $this->assertSame('OD1001', $onlineOrder->order_number);
        $this->assertSame('OD1002', $posOrder->order_number);
        $this->assertDatabaseHas('order_number_sequences', [
            'name' => 'orders',
            'last_number' => 1002,
        ]);
    }

    public function test_tracking_page_shows_order_progress_without_private_customer_details(): void
    {
        Order::factory()->create([
            'order_number' => 'OD1001',
            'status' => 'processing',
            'customer_name' => 'Private Customer',
            'customer_email' => 'private@example.com',
            'shipping_address' => 'Secret address',
        ]);

        $this->get(route('orders.track', ['order_number' => 'od1001']))
            ->assertOk()
            ->assertViewIs('templates.order-tracking')
            ->assertSee('OD1001')
            ->assertSee('Processing')
            ->assertSee('aria-valuenow="50"', false)
            ->assertDontSee('Private Customer')
            ->assertDontSee('private@example.com')
            ->assertDontSee('Secret address');
    }

    public function test_tracking_page_reports_cancelled_orders_without_a_progress_bar(): void
    {
        Order::factory()->create([
            'order_number' => 'OD1002',
            'status' => 'cancelled',
        ]);

        $this->get(route('orders.track', ['order_number' => 'OD1002']))
            ->assertOk()
            ->assertSee('Order cancelled')
            ->assertDontSee('role="progressbar"', false);
    }

    public function test_tracking_page_shows_a_not_found_message_for_unknown_order_numbers(): void
    {
        $this->get(route('orders.track', ['order_number' => 'OD9999']))
            ->assertOk()
            ->assertSee('We could not find that order number.');
    }
}
