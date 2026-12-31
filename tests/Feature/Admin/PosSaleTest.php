<?php

namespace Tests\Feature\Admin;

use App\Models\Attribute as ProductAttribute;
use App\Models\AttributeValue;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PosSaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_pos_lists_product_variations_and_shows_walk_in_contact_fields(): void
    {
        $admin = $this->posCashier();
        $this->createVariantProduct();

        $this->actingAs($admin)
            ->get(route('admin.pos.index'))
            ->assertOk()
            ->assertSee('Color')
            ->assertSee('Red')
            ->assertSee('Blue')
            ->assertSee('data-variant-select', false)
            ->assertSee('Walk-in contact details')
            ->assertSee('name="customer_email"', false)
            ->assertSee('name="customer_phone"', false);
    }

    public function test_pos_saves_selected_variation_and_uses_selected_customer_details(): void
    {
        $admin = $this->posCashier();
        [$warehouse, $product] = $this->createVariantProduct();
        $customer = User::factory()->create(['role' => 'user', 'name' => 'Registered Customer', 'email' => 'registered@example.test']);

        $this->actingAs($admin)
            ->post(route('admin.pos.store'), [
                'warehouse_id' => $warehouse->id,
                'customer_user_id' => $customer->id,
                'customer_name' => 'Forged Walk-in Name',
                'customer_email' => 'forged@example.test',
                'customer_phone' => '555-0100',
                'payment_method' => 'cash',
                'items' => [[
                    'product_id' => $product->id,
                    'quantity' => 1,
                    'options' => ['color' => 'Red'],
                ], [
                    'product_id' => $product->id,
                    'quantity' => 1,
                    'options' => ['color' => 'Blue'],
                ]],
            ])
            ->assertRedirect();

        $order = Order::query()->where('channel', 'pos')->firstOrFail();
        $this->assertSame($customer->id, $order->user_id);
        $this->assertSame('Registered Customer', $order->customer_name);
        $this->assertSame('registered@example.test', $order->customer_email);
        $this->assertNull($order->customer_phone);
        $this->assertEqualsCanonicalizing(
            [['color' => 'Red'], ['color' => 'Blue']],
            $order->items()->pluck('options')->all(),
        );
    }

    public function test_pos_rejects_variation_values_not_assigned_to_the_product(): void
    {
        $admin = $this->posCashier();
        [$warehouse, $product] = $this->createVariantProduct();

        foreach ([
            ['color' => 'Green'],
            [],
        ] as $options) {
            $this->actingAs($admin)
                ->from(route('admin.pos.index'))
                ->post(route('admin.pos.store'), [
                    'warehouse_id' => $warehouse->id,
                    'payment_method' => 'cash',
                    'items' => [[
                        'product_id' => $product->id,
                        'quantity' => 1,
                        'options' => $options,
                    ]],
                ])
                ->assertRedirect(route('admin.pos.index'))
                ->assertSessionHasErrors('items.0.options');
        }

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_walk_in_contact_details_are_stored_when_provided(): void
    {
        $admin = $this->posCashier();
        $warehouse = Warehouse::factory()->create(['is_default' => true]);
        $product = Product::factory()->create();
        DB::table('product_warehouse')->insert([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 5,
            'reorder_level' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.pos.store'), [
                'warehouse_id' => $warehouse->id,
                'customer_name' => 'Walk-in Customer',
                'customer_email' => 'walkin@example.test',
                'customer_phone' => '555-0199',
                'payment_method' => 'cash',
                'items' => [[
                    'product_id' => $product->id,
                    'quantity' => 1,
                ]],
            ])
            ->assertRedirect();

        $order = Order::query()->where('channel', 'pos')->firstOrFail();
        $this->assertSame('Walk-in Customer', $order->customer_name);
        $this->assertSame('walkin@example.test', $order->customer_email);
        $this->assertSame('555-0199', $order->customer_phone);
    }

    private function posCashier(): User
    {
        $role = Role::create(['name' => 'POS Cashier', 'guard_name' => 'web']);
        $role->givePermissionTo(['pos.view', 'pos.create']);
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($role);

        return $admin;
    }

    /**
     * @return array{Warehouse, Product}
     */
    private function createVariantProduct(): array
    {
        $warehouse = Warehouse::factory()->create(['is_default' => true]);
        $product = Product::factory()->create(['regular_price' => 50, 'sale_price' => null]);
        $attribute = ProductAttribute::factory()->create(['name' => 'Color', 'slug' => 'color']);
        $red = AttributeValue::factory()->create(['attribute_id' => $attribute->id, 'value' => 'Red', 'slug' => 'red']);
        $blue = AttributeValue::factory()->create(['attribute_id' => $attribute->id, 'value' => 'Blue', 'slug' => 'blue']);
        $product->attributeValues()->attach([$red->id, $blue->id]);
        DB::table('product_warehouse')->insert([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 5,
            'reorder_level' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [$warehouse, $product];
    }
}
