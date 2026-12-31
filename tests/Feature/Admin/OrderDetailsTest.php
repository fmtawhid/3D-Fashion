<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OrderDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_details_use_the_invoice_layout_without_losing_status_or_stock_details(): void
    {
        $role = Role::create(['name' => 'Order Reader', 'guard_name' => 'web']);
        $role->givePermissionTo('orders.view');
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($role);

        $order = Order::factory()->create([
            'order_number' => 'OL-INVOICE-TEST',
            'customer_name' => 'Invoice Customer',
            'customer_email' => 'invoice@example.test',
            'status' => 'pending',
        ]);
        $order->items()->create([
            'product_id' => Product::factory()->create()->id,
            'product_name' => 'Invoice Test Product',
            'product_sku' => 'INV-001',
            'quantity' => 2,
            'unit_price' => 50,
            'line_total' => 100,
            'options' => ['size' => 'Medium'],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee('Invoice')
            ->assertSee('Bill to')
            ->assertSee('Invoice Customer')
            ->assertSee('Invoice Test Product')
            ->assertSee('Amount due')
            ->assertSee('Order status')
            ->assertSee('Stock history')
            ->assertSee('No stock movements linked to this order.')
            ->assertDontSee('Save status');
    }
}
