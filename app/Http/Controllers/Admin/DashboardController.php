<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todaySales = Order::query()
            ->whereDate('created_at', today())
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->sum('total');
        $pendingOrders = Order::query()->where('status', 'pending')->count();
        $activeProducts = Product::query()->where('status', 'active')->count();
        $lowStockCount = DB::table('product_warehouse')
            ->whereColumn('quantity', '<=', 'reorder_level')
            ->count();
        $latestOrders = Order::query()
            ->withCount('items')
            ->latest()
            ->limit(8)
            ->get();
        $lowStockProducts = DB::table('product_warehouse')
            ->join('products', 'products.id', '=', 'product_warehouse.product_id')
            ->join('warehouses', 'warehouses.id', '=', 'product_warehouse.warehouse_id')
            ->whereColumn('product_warehouse.quantity', '<=', 'product_warehouse.reorder_level')
            ->orderBy('product_warehouse.quantity')
            ->limit(8)
            ->get([
                'products.name',
                'products.sku',
                'warehouses.name as warehouse_name',
                'product_warehouse.quantity',
                'product_warehouse.reorder_level',
            ]);

        return view('admin.dashboard', compact(
            'todaySales',
            'pendingOrders',
            'activeProducts',
            'lowStockCount',
            'latestOrders',
            'lowStockProducts',
        ));
    }
}
