<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStockAdjustmentRequest;
use App\Http\Requests\Admin\StoreStockTransferRequest;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $warehouses = Warehouse::query()->orderByDesc('is_default')->orderBy('name')->get();
        $selectedWarehouse = $request->filled('warehouse_id')
            ? Warehouse::query()->findOrFail($request->integer('warehouse_id'))
            : $warehouses->first();

        $lowStockProducts = DB::table('product_warehouse')
            ->join('products', 'products.id', '=', 'product_warehouse.product_id')
            ->join('warehouses', 'warehouses.id', '=', 'product_warehouse.warehouse_id')
            ->whereColumn('product_warehouse.quantity', '<=', 'product_warehouse.reorder_level')
            ->when($selectedWarehouse !== null, fn ($query) => $query->where('warehouses.id', $selectedWarehouse->id))
            ->orderBy('product_warehouse.quantity')
            ->limit(100)
            ->get([
                'products.id as product_id',
                'products.name as product_name',
                'products.sku',
                'warehouses.id as warehouse_id',
                'warehouses.name as warehouse_name',
                'product_warehouse.quantity',
                'product_warehouse.reorder_level',
            ]);

        $movementQuery = StockMovement::query()
            ->with(['product', 'warehouse', 'user', 'reference'])
            ->latest();

        if ($selectedWarehouse !== null) {
            $movementQuery->where('warehouse_id', $selectedWarehouse->id);
        }

        if ($request->filled('product_id')) {
            $movementQuery->where('product_id', $request->integer('product_id'));
        }

        return view('admin.inventory.index', [
            'warehouses' => $warehouses,
            'selectedWarehouse' => $selectedWarehouse,
            'lowStockProducts' => $lowStockProducts,
            'movements' => $movementQuery->paginate(25)->withQueryString(),
            'products' => Product::query()->where('status', '!=', 'archived')->orderBy('name')->get(),
            'filterProductId' => $request->integer('product_id') ?: null,
        ]);
    }

    public function adjust(StoreStockAdjustmentRequest $request, InventoryService $inventory): RedirectResponse
    {
        $data = $request->validated();
        $product = Product::query()->findOrFail($data['product_id']);
        $warehouse = Warehouse::query()->findOrFail($data['warehouse_id']);

        $inventory->adjust(
            $product,
            $warehouse,
            (int) $data['quantity_after'],
            $request->user(),
            $data['notes'] ?? null,
        );

        return to_route('admin.inventory.index', ['warehouse_id' => $warehouse->id])
            ->with('success', 'Stock count adjusted and ledger updated.');
    }

    public function transfer(StoreStockTransferRequest $request, InventoryService $inventory): RedirectResponse
    {
        $data = $request->validated();
        $transfer = DB::transaction(function () use ($data, $request, $inventory): StockTransfer {
            $transfer = StockTransfer::query()->create([
                'from_warehouse_id' => $data['from_warehouse_id'],
                'to_warehouse_id' => $data['to_warehouse_id'],
                'created_by' => $request->user()->id,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $product = Product::query()->findOrFail($item['product_id']);
                $quantity = (int) $item['quantity'];
                StockTransferItem::query()->create([
                    'stock_transfer_id' => $transfer->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                ]);

                $inventory->decrease(
                    $product,
                    Warehouse::query()->findOrFail($data['from_warehouse_id']),
                    $quantity,
                    'transfer_out',
                    $transfer,
                    $request->user(),
                );
                $inventory->increase(
                    $product,
                    Warehouse::query()->findOrFail($data['to_warehouse_id']),
                    $quantity,
                    'transfer_in',
                    $transfer,
                    $request->user(),
                );
            }

            return $transfer;
        }, attempts: 3);

        return to_route('admin.inventory.index', ['warehouse_id' => $transfer->to_warehouse_id])
            ->with('success', 'Stock transfer completed and recorded.');
    }
}
