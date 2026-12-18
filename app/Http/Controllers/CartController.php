<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cartService): View
    {
        $lines = $cartService->lines();
        $totals = $cartService->totals($lines);

        return view('templates.cart', compact('lines', 'totals'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'attribute_values' => ['nullable', 'array'],
            'attribute_values.*' => ['required', 'integer', 'distinct'],
        ]);

        if ($product->status !== 'active') {
            throw ValidationException::withMessages(['product' => 'This product is not available for sale.']);
        }

        $productValues = $product->attributeValues()->with('attribute')->get();
        $selectedValueIds = collect($validated['attribute_values'] ?? [])->map(fn ($id): int => (int) $id);
        $selectedValues = $productValues->whereIn('id', $selectedValueIds);
        $attributeIds = $productValues->pluck('attribute_id')->unique();

        if (
            $selectedValues->count() !== $selectedValueIds->count()
            || $attributeIds->diff($selectedValues->pluck('attribute_id'))->isNotEmpty()
        ) {
            throw ValidationException::withMessages([
                'attribute_values' => 'Choose one valid value for every product option.',
            ]);
        }

        $options = $selectedValues->sortBy('attribute_id')
            ->mapWithKeys(fn ($value): array => [$value->attribute_id => $value->id])
            ->all();
        $warehouse = Warehouse::default();
        $stock = (int) ($product->warehouses()
            ->whereKey($warehouse->id)
            ->first()
            ?->pivot
            ?->quantity ?? 0);
        $cart = session('cart', []);
        $cartKey = hash('sha256', $product->id.'|'.json_encode($options));
        $quantityInCart = collect($cart)
            ->where('product_id', $product->id)
            ->sum('quantity');
        $requestedQuantity = $quantityInCart + $validated['quantity'];

        if (! $warehouse->allow_negative_stock && $requestedQuantity > $stock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$stock} unit(s) are currently available.",
            ]);
        }

        $cart[$cartKey] = [
            'product_id' => $product->id,
            'quantity' => ($cart[$cartKey]['quantity'] ?? 0) + $validated['quantity'],
            'options' => $options,
        ];
        session()->put('cart', $cart);

        return to_route('cart')->with('success', 'Product added to your bag.');
    }

    public function update(Request $request, string $itemKey): RedirectResponse
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:20']]);
        $cart = session('cart', []);

        if (! isset($cart[$itemKey])) {
            return to_route('cart')->with('error', 'That cart item is no longer available.');
        }

        $product = Product::query()->findOrFail($cart[$itemKey]['product_id']);
        $warehouse = Warehouse::default();
        $stock = (int) ($product->warehouses()
            ->whereKey($warehouse->id)
            ->first()
            ?->pivot
            ?->quantity ?? 0);
        $otherItemsQuantity = collect($cart)
            ->except($itemKey)
            ->where('product_id', $product->id)
            ->sum('quantity');

        if (! $warehouse->allow_negative_stock && $otherItemsQuantity + $validated['quantity'] > $stock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$stock} unit(s) are currently available.",
            ]);
        }

        $cart[$itemKey]['quantity'] = $validated['quantity'];
        session()->put('cart', $cart);

        return to_route('cart')->with('success', 'Cart quantity updated.');
    }

    public function destroy(string $itemKey): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$itemKey]);
        session()->put('cart', $cart);

        return to_route('cart')->with('success', 'Item removed from your bag.');
    }
}
