<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePurchaseRequest;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(): View
    {
        $purchases = Purchase::query()
            ->with(['supplier', 'warehouse'])
            ->latest()
            ->paginate(12);

        return view('admin.purchases.index', compact('purchases'));
    }

    public function create(): View
    {
        return view('admin.purchases.create', $this->formData(new Purchase));
    }

    public function store(StorePurchaseRequest $request): RedirectResponse
    {
        $purchase = DB::transaction(function () use ($request): Purchase {
            $data = $request->validated();
            $items = $data['items'];
            unset($data['items']);
            $data['created_by'] = $request->user()->id;
            $data['status'] = 'draft';

            $purchase = Purchase::query()->create($data);
            $this->saveItems($purchase, $items, (float) ($data['discount'] ?? 0));

            return $purchase;
        });

        return to_route('admin.purchases.show', $purchase)->with('success', 'Purchase saved as a draft.');
    }

    public function show(Purchase $purchase): View
    {
        $purchase->load(['supplier', 'warehouse', 'creator', 'items.product', 'stockMovements']);

        return view('admin.purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase): View|RedirectResponse
    {
        if ($purchase->status !== 'draft') {
            return to_route('admin.purchases.show', $purchase)->with('error', 'Only draft purchases can be edited.');
        }

        return view('admin.purchases.edit', $this->formData($purchase->load('items')));
    }

    public function update(StorePurchaseRequest $request, Purchase $purchase): RedirectResponse
    {
        if ($purchase->status !== 'draft') {
            return to_route('admin.purchases.show', $purchase)->with('error', 'Only draft purchases can be edited.');
        }

        DB::transaction(function () use ($request, $purchase): void {
            $data = $request->validated();
            $items = $data['items'];
            unset($data['items']);

            $purchase->update($data);
            $purchase->items()->delete();
            $this->saveItems($purchase, $items, (float) ($data['discount'] ?? 0));
        });

        return to_route('admin.purchases.show', $purchase)->with('success', 'Purchase updated successfully.');
    }

    public function destroy(Purchase $purchase): RedirectResponse
    {
        if ($purchase->status !== 'draft') {
            return to_route('admin.purchases.show', $purchase)->with('error', 'Only draft purchases can be deleted.');
        }

        $purchase->delete();

        return to_route('admin.purchases.index')->with('success', 'Draft purchase deleted.');
    }

    public function confirm(Purchase $purchase, InventoryService $inventory): RedirectResponse
    {
        DB::transaction(function () use ($purchase, $inventory): void {
            $lockedPurchase = Purchase::query()
                ->with(['items.product', 'warehouse'])
                ->lockForUpdate()
                ->findOrFail($purchase->id);

            if ($lockedPurchase->status !== 'draft') {
                throw ValidationException::withMessages([
                    'purchase' => 'Only a draft purchase can be confirmed.',
                ]);
            }

            foreach ($lockedPurchase->items as $item) {
                $inventory->increase(
                    $item->product,
                    $lockedPurchase->warehouse,
                    $item->quantity,
                    'purchase',
                    $lockedPurchase,
                    request()->user(),
                    'Stock received from purchase '.$lockedPurchase->id,
                );
            }

            $lockedPurchase->update([
                'status' => 'confirmed',
                'purchased_at' => $lockedPurchase->purchased_at ?? now()->toDateString(),
            ]);
        });

        return to_route('admin.purchases.show', $purchase)->with('success', 'Purchase confirmed and stock received.');
    }

    /**
     * @return array{purchase: Purchase, suppliers: Collection, warehouses: Collection, products: Collection}
     */
    private function formData(Purchase $purchase): array
    {
        return [
            'purchase' => $purchase,
            'suppliers' => Supplier::query()->where('is_active', true)->orderBy('name')->get(),
            'warehouses' => Warehouse::query()->orderByDesc('is_default')->orderBy('name')->get(),
            'products' => Product::query()->where('status', 'active')->orderBy('name')->get(),
        ];
    }

    /**
     * @param  array<int, array{product_id: int, quantity: int, unit_cost: float|string, discount?: float|string|null}>  $items
     */
    private function saveItems(Purchase $purchase, array $items, float $purchaseDiscount): void
    {
        $subtotalCents = 0;
        $lineTotals = [];

        foreach ($items as $item) {
            $unitCostCents = (int) round((float) $item['unit_cost'] * 100);
            $lineSubtotal = $unitCostCents * (int) $item['quantity'];
            $lineDiscount = (int) round((float) ($item['discount'] ?? 0) * 100);

            if ($lineDiscount > $lineSubtotal) {
                throw ValidationException::withMessages([
                    'items' => 'A purchase line discount cannot exceed its line subtotal.',
                ]);
            }

            $subtotalCents += $lineSubtotal;
            $lineTotals[] = [
                'product_id' => (int) $item['product_id'],
                'quantity' => (int) $item['quantity'],
                'unit_cost' => $this->amount($unitCostCents),
                'discount' => $this->amount($lineDiscount),
                'line_total' => $this->amount($lineSubtotal - $lineDiscount),
            ];
        }

        $purchaseDiscountCents = (int) round($purchaseDiscount * 100);
        $afterLineDiscount = array_sum(array_map(
            fn (array $item): int => (int) round((float) $item['line_total'] * 100),
            $lineTotals,
        ));

        if ($purchaseDiscountCents > $afterLineDiscount) {
            throw ValidationException::withMessages([
                'discount' => 'Purchase discount cannot exceed the total after line discounts.',
            ]);
        }

        $purchase->items()->createMany($lineTotals);
        $purchase->update([
            'subtotal' => $this->amount($subtotalCents),
            'total' => $this->amount($afterLineDiscount - $purchaseDiscountCents),
        ]);
    }

    private function amount(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
