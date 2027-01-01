<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'period' => ['sometimes', 'in:today,7days,month,year,custom'],
            'start_date' => ['required_if:period,custom', 'nullable', 'date_format:Y-m-d'],
            'end_date' => ['required_if:period,custom', 'nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        $period = $filters['period'] ?? 'today';
        $now = now();

        if ($period === 'custom') {
            $startDate = Carbon::parse($filters['start_date'])->startOfDay();
            $endDate = Carbon::parse($filters['end_date'])->endOfDay();
        } else {
            $startDate = match ($period) {
                'today' => $now->copy()->startOfDay(),
                '7days' => $now->copy()->subDays(6)->startOfDay(),
                'month' => $now->copy()->subMonth()->startOfDay(),
                'year' => $now->copy()->subYear()->startOfDay(),
            };
            $endDate = $now->copy()->endOfDay();
        }

        $rangeLabel = $startDate->isSameDay($endDate)
            ? $startDate->format('M j, Y')
            : $startDate->format('M j, Y').' - '.$endDate->format('M j, Y');
        $grain = $startDate->isSameDay($endDate)
            ? 'hour'
            : ($startDate->diffInDays($endDate) < 90 ? 'day' : 'month');
        $buckets = $this->chartBuckets($startDate, $endDate, $grain);

        $trendRows = DB::table('orders')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw(
                $this->bucketExpression($grain).' as bucket, COUNT(*) as order_count, SUM(CASE WHEN status NOT IN (?, ?) THEN total ELSE 0 END) as sales_total',
                ['cancelled', 'refunded'],
            )
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get();

        $salesByBucket = [];
        $ordersByBucket = [];

        foreach ($trendRows as $row) {
            $key = (string) data_get($row, 'bucket');
            $salesByBucket[$key] = (float) data_get($row, 'sales_total');
            $ordersByBucket[$key] = (int) data_get($row, 'order_count');
        }

        $salesValues = array_map(fn (array $bucket): float => $salesByBucket[$bucket['key']] ?? 0.0, $buckets);
        $orderValues = array_map(fn (array $bucket): int => $ordersByBucket[$bucket['key']] ?? 0, $buckets);
        $periodSales = array_sum($salesValues);
        $periodOrders = array_sum($orderValues);
        $chartLabels = array_column($buckets, 'label');

        $orderStatusCounts = Order::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->orderBy('status')
            ->pluck('total', 'status');
        $statusColors = [
            'pending' => '#eaf0ff',
            'confirmed' => '#466ce1',
            'processing' => '#1b0d4f',
            'shipped' => '#466ce1',
            'delivered' => '#1b0d4f',
            'cancelled' => '#eaf0ff',
            'refunded' => '#466ce1',
        ];
        $orderStatusChart = [
            'labels' => $orderStatusCounts->keys()->map(fn (string $status): string => Str::headline($status))->all(),
            'values' => $orderStatusCounts->values()->map(fn ($total): int => (int) $total)->all(),
            'colors' => $orderStatusCounts->keys()->map(fn (string $status): string => $statusColors[$status] ?? '#466ce1')->all(),
        ];

        $purchaseItemTotals = DB::table('purchase_items')
            ->select('purchase_id')
            ->selectRaw('SUM(line_total) as lines_total')
            ->groupBy('purchase_id');
        $averagePurchaseCosts = DB::table('purchase_items as cost_items')
            ->join('purchases as purchase_headers', 'purchase_headers.id', '=', 'cost_items.purchase_id')
            ->joinSub($purchaseItemTotals, 'purchase_totals', function ($join): void {
                $join->on('purchase_totals.purchase_id', '=', 'purchase_headers.id');
            })
            ->where('purchase_headers.status', 'confirmed')
            ->whereDate('purchase_headers.purchased_at', '<=', $endDate->toDateString())
            ->groupBy('cost_items.product_id')
            ->select('cost_items.product_id')
            ->selectRaw(
                'SUM(cost_items.line_total - CASE WHEN purchase_totals.lines_total > 0 THEN purchase_headers.discount * cost_items.line_total / purchase_totals.lines_total ELSE 0 END) / NULLIF(SUM(cost_items.quantity), 0) as average_unit_cost',
            );
        $discountedItemSales = 'sales_items.line_total - CASE WHEN orders.subtotal > 0 THEN orders.discount * sales_items.line_total / orders.subtotal ELSE 0 END';
        $productProfitRows = DB::table('order_items as sales_items')
            ->join('orders', 'orders.id', '=', 'sales_items.order_id')
            ->leftJoinSub($averagePurchaseCosts, 'product_costs', function ($join): void {
                $join->on('product_costs.product_id', '=', 'sales_items.product_id');
            })
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->whereIn('orders.status', ['confirmed', 'processing', 'shipped', 'delivered'])
            ->groupBy('sales_items.product_id', 'sales_items.product_name', 'sales_items.product_sku')
            ->orderBy('sales_items.product_name')
            ->select([
                'sales_items.product_id',
                'sales_items.product_name',
                'sales_items.product_sku',
            ])
            ->selectRaw('MAX(product_costs.average_unit_cost) as average_buy_price')
            ->selectRaw(
                'SUM(CASE WHEN product_costs.average_unit_cost IS NOT NULL THEN sales_items.quantity ELSE 0 END) as costed_units',
            )
            ->selectRaw(
                'SUM(CASE WHEN product_costs.average_unit_cost IS NULL THEN sales_items.quantity ELSE 0 END) as uncosted_units',
            )
            ->selectRaw('SUM('.$discountedItemSales.') as total_sales')
            ->selectRaw(
                'SUM(CASE WHEN product_costs.average_unit_cost IS NOT NULL THEN '.$discountedItemSales.' ELSE 0 END) as net_sales',
            )
            ->selectRaw(
                'SUM(CASE WHEN product_costs.average_unit_cost IS NOT NULL THEN sales_items.quantity * product_costs.average_unit_cost ELSE 0 END) as cost_of_goods',
            )
            ->get();
        $periodProfitSales = (float) $productProfitRows->sum(fn ($row): float => (float) $row->net_sales);
        $periodCostOfGoods = (float) $productProfitRows->sum(fn ($row): float => (float) $row->cost_of_goods);
        $periodGrossProfit = round($periodProfitSales - $periodCostOfGoods, 2);
        $profitUncostedUnits = (int) $productProfitRows->sum(fn ($row): int => (int) $row->uncosted_units);

        $inventorySummary = DB::table('product_warehouse')
            ->join('products', 'products.id', '=', 'product_warehouse.product_id')
            ->where('product_warehouse.quantity', '>', 0)
            ->selectRaw('SUM(product_warehouse.quantity) as stock_units, SUM(product_warehouse.quantity * COALESCE(products.sale_price, products.regular_price)) as stock_value')
            ->first();
        $stockUnits = (int) ($inventorySummary->stock_units ?? 0);
        $stockValue = (float) ($inventorySummary->stock_value ?? 0);
        $stockByCategory = DB::table('product_warehouse')
            ->join('products', 'products.id', '=', 'product_warehouse.product_id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('product_warehouse.quantity', '>', 0)
            ->selectRaw("COALESCE(categories.title, 'Uncategorized') as category, SUM(product_warehouse.quantity * COALESCE(products.sale_price, products.regular_price)) as stock_value")
            ->groupBy('categories.title')
            ->orderByDesc('stock_value')
            ->limit(6)
            ->get();

        $pendingOrders = Order::query()->where('status', 'pending')->count();
        $activeProducts = Product::query()->where('status', 'active')->count();
        $totalCustomers = User::query()->where('role', 'user')->count();
        $lowStockCount = DB::table('product_warehouse')
            ->whereColumn('quantity', '<=', 'reorder_level')
            ->count();
        $latestOrders = Order::query()
            ->whereBetween('created_at', [$startDate, $endDate])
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

        return view('admin.dashboard', [
            'period' => $period,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'rangeLabel' => $rangeLabel,
            'periodSales' => $periodSales,
            'periodOrders' => $periodOrders,
            'salesTrend' => ['labels' => $chartLabels, 'values' => $salesValues],
            'ordersTrend' => ['labels' => $chartLabels, 'values' => $orderValues],
            'orderStatusChart' => $orderStatusChart,
            'productProfitRows' => $productProfitRows,
            'periodProfitSales' => round($periodProfitSales, 2),
            'periodCostOfGoods' => round($periodCostOfGoods, 2),
            'periodGrossProfit' => $periodGrossProfit,
            'profitUncostedUnits' => $profitUncostedUnits,
            'stockByCategory' => $stockByCategory,
            'pendingOrders' => $pendingOrders,
            'activeProducts' => $activeProducts,
            'stockUnits' => $stockUnits,
            'stockValue' => $stockValue,
            'totalCustomers' => $totalCustomers,
            'lowStockCount' => $lowStockCount,
            'latestOrders' => $latestOrders,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }

    /**
     * @return array<int, array{key: string, label: string}>
     */
    private function chartBuckets(Carbon $startDate, Carbon $endDate, string $grain): array
    {
        $cursor = $startDate->copy();
        $last = $endDate->copy();

        if ($grain === 'hour') {
            $cursor->startOfDay();
            $last->startOfDay();
        } elseif ($grain === 'day') {
            $cursor->startOfDay();
            $last->startOfDay();
        } else {
            $cursor->startOfMonth();
            $last->startOfMonth();
        }

        $buckets = [];

        while ($cursor->lessThanOrEqualTo($last)) {
            $key = match ($grain) {
                'hour' => $cursor->format('Y-m-d H:00:00'),
                'day' => $cursor->format('Y-m-d'),
                default => $cursor->format('Y-m'),
            };
            $label = match ($grain) {
                'hour' => $cursor->format('g A'),
                'day' => $cursor->format('M j'),
                default => $cursor->format('M Y'),
            };

            $buckets[] = ['key' => $key, 'label' => $label];

            match ($grain) {
                'hour' => $cursor->addHour(),
                'day' => $cursor->addDay(),
                default => $cursor->addMonth(),
            };
        }

        return $buckets;
    }

    private function bucketExpression(string $grain): string
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            return match ($grain) {
                'hour' => "strftime('%Y-%m-%d %H:00:00', created_at)",
                'day' => "strftime('%Y-%m-%d', created_at)",
                default => "strftime('%Y-%m', created_at)",
            };
        }

        if ($driver === 'pgsql') {
            return match ($grain) {
                'hour' => "to_char(created_at, 'YYYY-MM-DD HH24:00:00')",
                'day' => "to_char(created_at, 'YYYY-MM-DD')",
                default => "to_char(created_at, 'YYYY-MM')",
            };
        }

        return match ($grain) {
            'hour' => "DATE_FORMAT(created_at, '%Y-%m-%d %H:00:00')",
            'day' => 'DATE(created_at)',
            default => "DATE_FORMAT(created_at, '%Y-%m')",
        };
    }
}
