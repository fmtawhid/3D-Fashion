<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'start_date' => ['sometimes', 'nullable', 'required_with:end_date', 'date_format:Y-m-d'],
            'end_date' => ['sometimes', 'nullable', 'required_with:start_date', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        $startDate = Carbon::parse($filters['start_date'] ?? now()->startOfMonth()->toDateString())->startOfDay();
        $endDate = Carbon::parse($filters['end_date'] ?? now()->toDateString())->endOfDay();

        $salesSummary = Order::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('COUNT(*) as order_count')
            ->selectRaw(
                'SUM(CASE WHEN status NOT IN (?, ?) THEN total ELSE 0 END) as sales_total',
                ['cancelled', 'refunded'],
            )
            ->selectRaw(
                'SUM(CASE WHEN status IN (?, ?) THEN 1 ELSE 0 END) as excluded_orders',
                ['cancelled', 'refunded'],
            )
            ->first();

        $salesByStatus = Order::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('status')
            ->selectRaw('COUNT(*) as order_count')
            ->selectRaw('SUM(total) as order_total')
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->whereNotIn('orders.status', ['cancelled', 'refunded'])
            ->groupBy('order_items.product_name', 'order_items.product_sku')
            ->select('order_items.product_name', 'order_items.product_sku')
            ->selectRaw('SUM(order_items.quantity) as units_sold')
            ->selectRaw(
                'SUM(CASE WHEN orders.subtotal > 0 THEN order_items.line_total - orders.discount * order_items.line_total / orders.subtotal ELSE order_items.line_total END) as net_sales',
            )
            ->orderByDesc('units_sold')
            ->limit(10)
            ->get();

        $purchaseSummary = Purchase::query()
            ->where('status', 'confirmed')
            ->whereBetween('purchased_at', [$startDate->toDateString(), $endDate->toDateString()])
            ->selectRaw('COUNT(*) as purchase_count')
            ->selectRaw('SUM(total) as purchase_total')
            ->first();

        $purchasesBySupplier = DB::table('purchases')
            ->join('suppliers', 'suppliers.id', '=', 'purchases.supplier_id')
            ->where('purchases.status', 'confirmed')
            ->whereBetween('purchases.purchased_at', [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('suppliers.id', 'suppliers.name')
            ->select('suppliers.name as supplier_name')
            ->selectRaw('COUNT(*) as purchase_count')
            ->selectRaw('SUM(purchases.total) as purchase_total')
            ->orderByDesc('purchase_total')
            ->get();

        $latestPurchases = Purchase::query()
            ->with('supplier')
            ->where('status', 'confirmed')
            ->whereBetween('purchased_at', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderByDesc('purchased_at')
            ->limit(10)
            ->get();

        $inventorySummary = DB::table('product_warehouse')
            ->join('products', 'products.id', '=', 'product_warehouse.product_id')
            ->where('product_warehouse.quantity', '>', 0)
            ->selectRaw('SUM(product_warehouse.quantity) as stock_units')
            ->selectRaw(
                'SUM(product_warehouse.quantity * COALESCE(products.sale_price, products.regular_price)) as stock_value',
            )
            ->first();

        $lowStockProducts = DB::table('product_warehouse')
            ->join('products', 'products.id', '=', 'product_warehouse.product_id')
            ->join('warehouses', 'warehouses.id', '=', 'product_warehouse.warehouse_id')
            ->whereColumn('product_warehouse.quantity', '<=', 'product_warehouse.reorder_level')
            ->orderBy('product_warehouse.quantity')
            ->limit(10)
            ->get([
                'products.name as product_name',
                'products.sku',
                'warehouses.name as warehouse_name',
                'product_warehouse.quantity',
                'product_warehouse.reorder_level',
            ]);

        $customerCount = User::query()
            ->where('role', 'user')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        $latestCustomers = User::query()
            ->where('role', 'user')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get(['name', 'email', 'created_at']);

        return view('admin.reports.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'salesSummary' => $salesSummary,
            'salesByStatus' => $salesByStatus,
            'topProducts' => $topProducts,
            'purchaseSummary' => $purchaseSummary,
            'purchasesBySupplier' => $purchasesBySupplier,
            'latestPurchases' => $latestPurchases,
            'inventorySummary' => $inventorySummary,
            'lowStockProducts' => $lowStockProducts,
            'customerCount' => $customerCount,
            'latestCustomers' => $latestCustomers,
        ]);
    }
}
