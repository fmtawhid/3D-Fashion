<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_date_range_filters_charts_and_calculates_current_stock_value(): void
    {
        $this->travelTo(Carbon::parse('2026-12-31 14:30:00'));
        $admin = $this->dashboardViewer();

        Order::factory()->create([
            'status' => 'delivered',
            'total' => 250,
            'created_at' => Carbon::parse('2026-12-31 10:00:00'),
        ]);
        Order::factory()->create([
            'status' => 'pending',
            'total' => 75,
            'created_at' => Carbon::parse('2026-12-28 10:00:00'),
        ]);
        Order::factory()->create([
            'status' => 'cancelled',
            'total' => 50,
            'created_at' => Carbon::parse('2026-12-31 11:00:00'),
        ]);
        Order::factory()->create([
            'status' => 'delivered',
            'total' => 500,
            'created_at' => Carbon::parse('2026-12-20 10:00:00'),
        ]);

        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create(['regular_price' => 100, 'sale_price' => 80]);
        DB::table('product_warehouse')->insert([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 3,
            'reorder_level' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', [
                'period' => 'custom',
                'start_date' => '2026-12-25',
                'end_date' => '2026-12-31',
            ]))
            ->assertOk()
            ->assertViewHas('periodSales', 325.0)
            ->assertViewHas('periodOrders', 3)
            ->assertViewHas('stockUnits', 3)
            ->assertViewHas('stockValue', 240.0)
            ->assertViewHas('salesTrend', fn (array $trend): bool => count($trend['labels']) === 7 && array_sum($trend['values']) === 325.0)
            ->assertViewHas('ordersTrend', fn (array $trend): bool => count($trend['labels']) === 7 && array_sum($trend['values']) === 3)
            ->assertSee('Inventory value by category');
    }

    public function test_custom_dashboard_range_rejects_an_end_date_before_the_start_date(): void
    {
        $admin = $this->dashboardViewer();

        $this->actingAs($admin)
            ->get(route('admin.dashboard', [
                'period' => 'custom',
                'start_date' => '2026-12-31',
                'end_date' => '2026-12-30',
            ]))
            ->assertSessionHasErrors('end_date');
    }

    public function test_dashboard_calculates_discounted_gross_profit_from_weighted_confirmed_purchase_costs(): void
    {
        $this->travelTo(Carbon::parse('2026-12-31 14:30:00'));
        $admin = $this->dashboardViewer();
        $warehouse = Warehouse::factory()->create();
        $supplier = Supplier::query()->create(['name' => 'Profit Test Supplier']);
        $product = Product::factory()->create([
            'name' => 'Priced Test Product',
            'regular_price' => 150,
        ]);

        $discountedPurchase = Purchase::query()->create([
            'supplier_id' => $supplier->id,
            'warehouse_id' => $warehouse->id,
            'status' => 'confirmed',
            'purchased_at' => '2026-12-30',
            'subtotal' => 200,
            'discount' => 19,
            'total' => 171,
        ]);
        $discountedPurchase->items()->create([
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_cost' => 100,
            'discount' => 10,
            'line_total' => 190,
        ]);

        $secondPurchase = Purchase::query()->create([
            'supplier_id' => $supplier->id,
            'warehouse_id' => $warehouse->id,
            'status' => 'confirmed',
            'purchased_at' => '2026-12-31',
            'subtotal' => 90,
            'discount' => 0,
            'total' => 90,
        ]);
        $secondPurchase->items()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_cost' => 90,
            'discount' => 0,
            'line_total' => 90,
        ]);

        $sale = Order::factory()->create([
            'status' => 'delivered',
            'subtotal' => 300,
            'discount' => 30,
            'total' => 270,
            'created_at' => Carbon::parse('2026-12-31 10:00:00'),
        ]);
        $sale->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'quantity' => 2,
            'unit_price' => 150,
            'line_total' => 300,
        ]);

        $uncostedProduct = Product::factory()->create(['name' => 'Uncosted Test Product']);
        $uncostedSale = Order::factory()->create([
            'status' => 'confirmed',
            'subtotal' => 200,
            'total' => 200,
            'created_at' => Carbon::parse('2026-12-31 11:00:00'),
        ]);
        $uncostedSale->items()->create([
            'product_id' => $uncostedProduct->id,
            'product_name' => $uncostedProduct->name,
            'product_sku' => $uncostedProduct->sku,
            'quantity' => 2,
            'unit_price' => 100,
            'line_total' => 200,
        ]);

        $pendingSale = Order::factory()->create([
            'status' => 'pending',
            'subtotal' => 500,
            'total' => 500,
            'created_at' => Carbon::parse('2026-12-31 12:00:00'),
        ]);
        $pendingSale->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'quantity' => 1,
            'unit_price' => 500,
            'line_total' => 500,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('periodProfitSales', 270.0)
            ->assertViewHas('periodCostOfGoods', 174.0)
            ->assertViewHas('periodGrossProfit', 96.0)
            ->assertViewHas('profitUncostedUnits', 2)
            ->assertSee('Sale price vs buy cost by product')
            ->assertSee('৳135.00')
            ->assertSee('৳87.00')
            ->assertSee('2 sold units have no confirmed purchase cost recorded');
    }

    private function dashboardViewer(): User
    {
        $role = Role::create(['name' => 'Dashboard Viewer', 'guard_name' => 'web']);
        $role->givePermissionTo('dashboard.view');
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($role);

        return $admin;
    }
}
