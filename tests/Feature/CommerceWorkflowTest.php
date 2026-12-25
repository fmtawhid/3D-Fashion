<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Notifications\OrderCreatedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommerceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_online_order_creates_admin_notification_and_shows_it_in_the_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'user']);
        $warehouse = Warehouse::factory()->create(['is_default' => true]);
        $product = Product::factory()->create(['regular_price' => '80.00']);
        $warehouse->products()->attach($product, ['quantity' => 3, 'reorder_level' => 2]);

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
            ]);

        $order = Order::query()->firstOrFail();
        $notification = $admin->notifications()->firstOrFail();

        $response->assertRedirect(route('orders.confirmation', $order->confirmation_token));
        $this->assertSame($customer->id, $order->user_id);
        $this->assertSame(OrderCreatedNotification::class, $notification->type);
        $this->assertSame($order->order_number, $notification->data['order_number']);
        $this->assertSame(0, $customer->notifications()->count());
        $this->assertDatabaseCount('notifications', 1);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('1 unread')
            ->assertSee('New order received')
            ->assertSee($order->order_number)
            ->assertSee('max-h-80 overflow-y-auto', false);
    }
}
