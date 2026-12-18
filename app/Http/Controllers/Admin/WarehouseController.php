<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreWarehouseRequest;
use App\Http\Requests\Admin\UpdateWarehouseRequest;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public function index(): View
    {
        $warehouses = Warehouse::query()
            ->withCount('products')
            ->withSum('products as total_stock', 'product_warehouse.quantity')
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.warehouses.index', compact('warehouses'));
    }

    public function create(): View
    {
        return view('admin.warehouses.create', ['warehouse' => new Warehouse]);
    }

    public function store(StoreWarehouseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['allow_negative_stock'] = $request->boolean('allow_negative_stock');
        $data['is_default'] = $request->boolean('is_default') || ! Warehouse::query()->exists();

        $warehouse = DB::transaction(function () use ($data): Warehouse {
            if ($data['is_default']) {
                Warehouse::query()->update(['is_default' => false]);
            }

            return Warehouse::query()->create($data);
        });

        return to_route('admin.warehouses.show', $warehouse)->with('success', 'Warehouse created successfully.');
    }

    public function show(Warehouse $warehouse): View
    {
        $products = $warehouse->products()
            ->with('category')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.warehouses.show', compact('warehouse', 'products'));
    }

    public function edit(Warehouse $warehouse): View
    {
        return view('admin.warehouses.edit', compact('warehouse'));
    }

    public function update(UpdateWarehouseRequest $request, Warehouse $warehouse): RedirectResponse
    {
        $data = $request->validated();
        $data['allow_negative_stock'] = $request->boolean('allow_negative_stock');
        $data['is_default'] = $request->boolean('is_default');

        DB::transaction(function () use ($warehouse, $data): void {
            if ($data['is_default']) {
                Warehouse::query()->where('id', '!=', $warehouse->id)->update(['is_default' => false]);
            } elseif ($warehouse->is_default) {
                throw ValidationException::withMessages([
                    'is_default' => 'Choose another default warehouse before removing this one as default.',
                ]);
            }

            $warehouse->update($data);
        });

        return to_route('admin.warehouses.show', $warehouse)->with('success', 'Warehouse updated successfully.');
    }

    public function destroy(Warehouse $warehouse): RedirectResponse
    {
        if (
            $warehouse->is_default
            || $warehouse->products()->exists()
            || $warehouse->stockMovements()->exists()
            || $warehouse->purchases()->exists()
            || $warehouse->orders()->exists()
        ) {
            return back()->with('error', 'This warehouse is the default location or has stock/history and cannot be deleted.');
        }

        $warehouse->delete();

        return to_route('admin.warehouses.index')->with('success', 'Warehouse deleted successfully.');
    }
}
