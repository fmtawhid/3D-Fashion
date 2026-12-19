<?php

namespace App\Services;

use App\Models\Product;

class CartService
{
    /**
     * @return array<int, array{key: string, product: Product, quantity: int, options: array<string, string>, image_path: ?string, unit_price: string, line_total: string}>
     */
    public function lines(): array
    {
        $cart = session('cart', []);
        $productIds = collect($cart)->pluck('product_id')->unique()->all();
        $products = Product::query()
            ->with(['images', 'attributeValues.attribute'])
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        return collect($cart)
            ->map(function (array $item, string $key) use ($products): ?array {
                $product = $products->get($item['product_id']);

                if ($product === null) {
                    return null;
                }

                $selectedValues = $product->attributeValues
                    ->whereIn('id', array_values($item['options'] ?? []))
                    ->keyBy('attribute_id');
                $options = [];
                $imagePath = null;

                foreach ($selectedValues as $value) {
                    $options[$value->attribute->name] = $value->value;

                    if ($value->attribute->type === 'color' && $value->pivot->image_path !== null) {
                        $imagePath = $value->pivot->image_path;
                    }
                }

                $imagePath ??= $product->images->firstWhere('is_primary', true)?->path
                    ?? $product->images->first()?->path;
                $unitPrice = $product->currentPrice();

                return [
                    'key' => $key,
                    'product' => $product,
                    'quantity' => (int) $item['quantity'],
                    'options' => $options,
                    'image_path' => $imagePath,
                    'unit_price' => $unitPrice,
                    'line_total' => $this->amount($this->cents($unitPrice) * (int) $item['quantity']),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param  array<int, array{unit_price: string, quantity: int}>  $lines
     * @return array{subtotal: string, shipping: string, total: string}
     */
    public function totals(array $lines): array
    {
        $subtotalCents = array_sum(array_map(
            fn (array $line): int => $this->cents($line['unit_price']) * $line['quantity'],
            $lines,
        ));
        $shippingCents = $subtotalCents === 0 || $subtotalCents >= 15000 ? 0 : 1200;

        return [
            'subtotal' => $this->amount($subtotalCents),
            'shipping' => $this->amount($shippingCents),
            'total' => $this->amount($subtotalCents + $shippingCents),
        ];
    }

    private function cents(string|int|float $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    private function amount(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
