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
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_are_filtered_and_include_sales_purchase_inventory_and_customer_data(): void
    {
        $this->travelTo(Carbon::parse('2026-12-31 14:30:00'));
        $admin = $this->reportViewer();
        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Report Product',
            'sku' => 'REPORT-1',
            'regular_price' => 100,
            'sale_price' => 80,
        ]);

        $order = Order::factory()->create([
            'status' => 'delivered',
            'subtotal' => 100,
            'discount' => 10,
            'total' => 90,
            'created_at' => Carbon::parse('2026-12-30 10:00:00'),
        ]);
        $order->items()->create([
            'product_id' => $product->getKey(),
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'quantity' => 1,
            'unit_price' => 100,
            'line_total' => 100,
        ]);
        Order::factory()->create([
            'status' => 'cancelled',
            'total' => 250,
            'created_at' => Carbon::parse('2026-12-30 11:00:00'),
        ]);

        $supplier = Supplier::query()->create(['name' => 'Report Supplier']);
        Purchase::query()->create([
            'supplier_id' => $supplier->getKey(),
            'warehouse_id' => $warehouse->getKey(),
            'status' => 'confirmed',
            'purchased_at' => '2026-12-29',
            'total' => 60,
        ]);

        DB::table('product_warehouse')->insert([
            'product_id' => $product->getKey(),
            'warehouse_id' => $warehouse->getKey(),
            'quantity' => 3,
            'reorder_level' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        User::factory()->create([
            'role' => 'user',
            'name' => 'Report Customer',
            'created_at' => Carbon::parse('2026-12-30 12:00:00'),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index', [
                'start_date' => '2026-12-29',
                'end_date' => '2026-12-31',
            ]))
            ->assertOk()
            ->assertViewHas('salesSummary', fn ($summary): bool => (float) $summary->sales_total === 90.0
                && (int) $summary->order_count === 2
                && (int) $summary->excluded_orders === 1)
            ->assertViewHas('purchaseSummary', fn ($summary): bool => (float) $summary->purchase_total === 60.0
                && (int) $summary->purchase_count === 1)
            ->assertViewHas('inventorySummary', fn ($summary): bool => (int) $summary->stock_units === 3
                && (float) $summary->stock_value === 240.0)
            ->assertViewHas('customerCount', 1)
            ->assertSee('Report Product')
            ->assertSee('Report Supplier')
            ->assertSee('Report Customer');
    }

    public function test_reports_require_reports_view_permission_and_permission_is_assignable_to_roles(): void
    {
        $role = Role::query()->create(['name' => 'Report Reader', 'guard_name' => 'web']);
        $role->givePermissionTo(Permission::findByName('reports.view', 'web'));
        $reader = User::factory()->create(['role' => 'admin']);
        $reader->assignRole($role);

        $this->actingAs($reader)->get(route('admin.reports.index'))->assertOk();

        $unprivileged = User::factory()->create(['role' => 'admin']);
        $this->actingAs($unprivileged)->get(route('admin.reports.index'))->assertForbidden();

        $superAdminRole = Role::findByName('Super Admin', 'web');
        $this->assertTrue($superAdminRole->hasPermissionTo('reports.view'));

        $superAdmin = User::factory()->create(['role' => 'admin']);
        $superAdmin->assignRole($superAdminRole);
        $this->actingAs($superAdmin)->get(route('admin.roles.create'))
            ->assertOk()
            ->assertSee('reports')
            ->assertSee('View');
    }

    public function test_report_date_filters_require_a_valid_ordered_range(): void
    {
        $admin = $this->reportViewer();

        $this->actingAs($admin)
            ->get(route('admin.reports.index', [
                'start_date' => '2026-12-31',
                'end_date' => '2026-12-30',
            ]))
            ->assertSessionHasErrors('end_date');
    }

    private function reportViewer(): User
    {
        $role = Role::query()->create(['name' => 'Report Viewer', 'guard_name' => 'web']);
        $role->givePermissionTo(Permission::findByName('reports.view', 'web'));

        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($role);

        return $admin;
    }
}
