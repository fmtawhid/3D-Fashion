<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function increase(
        Product $product,
        Warehouse $warehouse,
        int $quantity,
        string $type,
        ?Model $reference = null,
        ?User $user = null,
        ?string $notes = null,
    ): StockMovement {
        if ($quantity < 1) {
            throw ValidationException::withMessages(['quantity' => 'Quantity must be greater than zero.']);
        }

        return $this->change($product, $warehouse, $quantity, $type, $reference, $user, $notes);
    }

    public function decrease(
        Product $product,
        Warehouse $warehouse,
        int $quantity,
        string $type,
        ?Model $reference = null,
        ?User $user = null,
        ?string $notes = null,
    ): StockMovement {
        if ($quantity < 1) {
            throw ValidationException::withMessages(['quantity' => 'Quantity must be greater than zero.']);
        }

        return $this->change($product, $warehouse, -$quantity, $type, $reference, $user, $notes);
    }

    public function adjust(
        Product $product,
        Warehouse $warehouse,
        int $targetQuantity,
        ?User $user = null,
        ?string $notes = null,
    ): ?StockMovement {
        return DB::transaction(function () use ($product, $warehouse, $targetQuantity, $user, $notes): ?StockMovement {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);
            $lockedWarehouse = Warehouse::query()->lockForUpdate()->findOrFail($warehouse->id);
            $this->ensureBalanceExists($lockedProduct, $lockedWarehouse);

            $balance = DB::table('product_warehouse')
                ->where('product_id', $lockedProduct->id)
                ->where('warehouse_id', $lockedWarehouse->id)
                ->lockForUpdate()
                ->first();

            $difference = $targetQuantity - (int) $balance->quantity;

            if ($difference === 0) {
                return null;
            }

            return $this->saveChange(
                $lockedProduct,
                $lockedWarehouse,
                $difference,
                'adjustment',
                null,
                $user,
                $notes,
                (int) $balance->quantity,
            );
        });
    }

    private function change(
        Product $product,
        Warehouse $warehouse,
        int $difference,
        string $type,
        ?Model $reference,
        ?User $user,
        ?string $notes,
    ): StockMovement {
        return DB::transaction(function () use ($product, $warehouse, $difference, $type, $reference, $user, $notes): StockMovement {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);
            $lockedWarehouse = Warehouse::query()->lockForUpdate()->findOrFail($warehouse->id);
            $this->ensureBalanceExists($lockedProduct, $lockedWarehouse);

            $balance = DB::table('product_warehouse')
                ->where('product_id', $lockedProduct->id)
                ->where('warehouse_id', $lockedWarehouse->id)
                ->lockForUpdate()
                ->first();

            return $this->saveChange(
                $lockedProduct,
                $lockedWarehouse,
                $difference,
                $type,
                $reference,
                $user,
                $notes,
                (int) $balance->quantity,
            );
        });
    }

    private function saveChange(
        Product $product,
        Warehouse $warehouse,
        int $difference,
        string $type,
        ?Model $reference,
        ?User $user,
        ?string $notes,
        int $before,
    ): StockMovement {
        $after = $before + $difference;

        if ($after < 0 && ! $warehouse->allow_negative_stock) {
            throw ValidationException::withMessages([
                'stock' => "There is not enough stock for {$product->name} at {$warehouse->name}.",
            ]);
        }

        DB::table('product_warehouse')
            ->where('product_id', $product->id)
            ->where('warehouse_id', $warehouse->id)
            ->update([
                'quantity' => $after,
                'updated_at' => now(),
            ]);

        $movement = new StockMovement([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'user_id' => $user?->id,
            'type' => $type,
            'quantity_change' => $difference,
            'quantity_before' => $before,
            'quantity_after' => $after,
            'notes' => $notes,
        ]);

        if ($reference !== null) {
            $movement->reference()->associate($reference);
        }

        $movement->save();

        $totalQuantity = DB::table('product_warehouse')
            ->where('product_id', $product->id)
            ->sum('quantity');

        $product->update(['stock_quantity' => $totalQuantity]);

        return $movement;
    }

    private function ensureBalanceExists(Product $product, Warehouse $warehouse): void
    {
        $exists = DB::table('product_warehouse')
            ->where('product_id', $product->id)
            ->where('warehouse_id', $warehouse->id)
            ->exists();

        if (! $exists) {
            DB::table('product_warehouse')->insert([
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 0,
                'reorder_level' => $product->low_stock_threshold,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
