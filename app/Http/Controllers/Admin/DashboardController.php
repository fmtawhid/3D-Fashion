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
            'pending' => '#f59e0b',
            'confirmed' => '#0ea5e9',
            'processing' => '#6366f1',
            'shipped' => '#8b5cf6',
            'delivered' => '#10b981',
            'cancelled' => '#f43f5e',
            'refunded' => '#64748b',
        ];
        $orderStatusChart = [
            'labels' => $orderStatusCounts->keys()->map(fn (string $status): string => Str::headline($status))->all(),
            'values' => $orderStatusCounts->values()->map(fn ($total): int => (int) $total)->all(),
            'colors' => $orderStatusCounts->keys()->map(fn (string $status): string => $statusColors[$status] ?? '#94a3b8')->all(),
        ];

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
