<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePosOrderRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(Request $request): View
    {
        $warehouses = Warehouse::query()->orderByDesc('is_default')->orderBy('name')->get();
        $selectedWarehouse = $request->filled('warehouse_id')
            ? Warehouse::query()->findOrFail($request->integer('warehouse_id'))
            : $warehouses->first();
        $products = Product::query()
            ->where('status', 'active')
            ->with(['category', 'images', 'warehouses', 'attributeValues.attribute'])
            ->orderBy('name')
            ->get();
        $categories = Category::query()->whereHas('products', fn ($query) => $query->where('status', 'active'))->orderBy('title')->get();
        $customers = User::query()->where('role', 'user')->orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.pos.index', compact('products', 'categories', 'customers', 'warehouses', 'selectedWarehouse'));
    }

    public function store(StorePosOrderRequest $request, OrderService $orders): RedirectResponse
    {
        $order = $orders->createPos($request->validated(), $request->user());

        return to_route('admin.orders.show', $order)->with('success', 'POS sale completed and stock updated.');
    }
}
