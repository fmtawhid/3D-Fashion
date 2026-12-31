<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\Product;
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

    private function dashboardViewer(): User
    {
        $role = Role::create(['name' => 'Dashboard Viewer', 'guard_name' => 'web']);
        $role->givePermissionTo('dashboard.view');
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($role);

        return $admin;
    }
}
