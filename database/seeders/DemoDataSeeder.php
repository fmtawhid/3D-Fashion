<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);
        $this->call(InventorySeeder::class);

        DB::transaction(function (): void {
            $clothing = Category::query()->where('slug', 'clothing')->firstOrFail();
            $accessories = Category::query()->where('slug', 'accessories')->firstOrFail();
            $shoes = Category::query()->where('slug', 'shoes')->firstOrFail();
            $bags = Category::query()->where('slug', 'bags')->firstOrFail();
            $dresses = Category::query()->where('slug', 'dresses')->firstOrFail();
            $warehouse = Warehouse::default();
            $supplier = Supplier::query()->firstOrCreate(
                ['email' => 'sample-supplier@orilove.test'],
                [
                    'name' => 'OriLove Sample Supplier',
                    'phone' => '+1 555 010 2000',
                    'address' => 'Sample supplier address',
                    'notes' => 'Seeded example supplier.',
                    'is_active' => true,
                ],
            );

            $attributeDefinitions = [
                'color' => ['name' => 'Color', 'values' => [
                    'black' => ['Black', '#171717'],
                    'olive' => ['Olive', '#68745A'],
                    'oatmeal' => ['Oatmeal', '#D8CCB4'],
                ]],
                'size' => ['name' => 'Size', 'values' => [
                    's' => ['S', null],
                    'm' => ['M', null],
                    'l' => ['L', null],
                    'one-size' => ['One size', null],
                ]],
                'material' => ['name' => 'Material', 'values' => [
                    'recycled-nylon' => ['Recycled nylon', null],
                    'recycled-polyester' => ['Recycled polyester', null],
                    'wool-blend' => ['Wool blend', null],
                    'linen' => ['Linen', null],
                    'cotton' => ['Cotton', null],
                    'canvas' => ['Canvas', null],
                ]],
                'style' => ['name' => 'Style', 'values' => [
                    'relaxed-fit' => ['Relaxed fit', null],
                    'regular-fit' => ['Regular fit', null],
                    'classic-wrap' => ['Classic wrap', null],
                ]],
            ];
            $attributeValues = [];

            foreach ($attributeDefinitions as $slug => $definition) {
                $attribute = Attribute::query()->firstOrCreate(
                    ['slug' => $slug],
                    ['name' => $definition['name'], 'type' => 'select', 'is_filterable' => true],
                );

                foreach ($definition['values'] as $valueSlug => [$value, $swatchColor]) {
                    $attributeValues[$slug][$valueSlug] = AttributeValue::query()->firstOrCreate(
                        ['attribute_id' => $attribute->id, 'slug' => $valueSlug],
                        ['value' => $value, 'swatch_color' => $swatchColor],
                    );
                }
            }

            $productDefinitions = [
                [
                    'category_id' => $clothing->id,
                    'name' => 'Cloud Quilted Jacket',
                    'slug' => 'cloud-quilted-jacket',
                    'sku' => 'ORI-DEMO-JKT-001',
                    'brand' => 'OriLove',
                    'short_description' => 'A lightweight quilted layer for cool days.',
                    'description' => 'A versatile quilted jacket with a comfortable relaxed fit.',
                    'regular_price' => 129.00,
                    'sale_price' => 109.00,
                    'status' => 'active',
                    'is_featured' => true,
                    'seo_title' => 'Cloud Quilted Jacket',
                    'seo_description' => 'Shop the Cloud Quilted Jacket from OriLove.',
                    'values' => [
                        'color' => ['black', 'olive', 'oatmeal'],
                        'size' => ['s', 'm', 'l'],
                        'material' => ['recycled-nylon'],
                        'style' => ['relaxed-fit'],
                    ],
                    'quantity' => 8,
                    'unit_cost' => 68.00,
                ],
                [
                    'category_id' => $clothing->id,
                    'name' => 'Alpine Fleece Pullover',
                    'slug' => 'alpine-fleece-pullover',
                    'sku' => 'ORI-DEMO-FLC-001',
                    'brand' => 'OriLove',
                    'short_description' => 'A soft fleece pullover for everyday warmth.',
                    'description' => 'A comfortable fleece layer made for daily wear and weekend walks.',
                    'regular_price' => 89.00,
                    'sale_price' => null,
                    'status' => 'active',
                    'is_featured' => true,
                    'seo_title' => 'Alpine Fleece Pullover',
                    'seo_description' => 'Shop the Alpine Fleece Pullover from OriLove.',
                    'values' => [
                        'color' => ['olive', 'oatmeal'],
                        'size' => ['s', 'm', 'l'],
                        'material' => ['recycled-polyester'],
                        'style' => ['regular-fit'],
                    ],
                    'quantity' => 10,
                    'unit_cost' => 42.00,
                ],
                [
                    'category_id' => $accessories->id,
                    'name' => 'Everyday Wool Scarf',
                    'slug' => 'everyday-wool-scarf',
                    'sku' => 'ORI-DEMO-SCF-001',
                    'brand' => 'OriLove',
                    'short_description' => 'A soft wool-blend scarf in easy-to-layer colors.',
                    'description' => 'A warm, versatile scarf finished for daily layering.',
                    'regular_price' => 39.00,
                    'sale_price' => null,
                    'status' => 'active',
                    'is_featured' => false,
                    'seo_title' => 'Everyday Wool Scarf',
                    'seo_description' => 'Shop the Everyday Wool Scarf from OriLove.',
                    'values' => [
                        'color' => ['black', 'oatmeal'],
                        'size' => ['one-size'],
                        'material' => ['wool-blend'],
                        'style' => ['classic-wrap'],
                    ],
                    'quantity' => 20,
                    'unit_cost' => 16.00,
                ],
                [
                    'category_id' => $dresses->id,
                    'name' => 'Linen Midi Dress',
                    'slug' => 'linen-midi-dress',
                    'sku' => 'ORI-DEMO-DRE-001',
                    'brand' => 'OriLove',
                    'short_description' => 'A breathable linen dress with an easy midi length.',
                    'description' => 'A versatile linen midi dress designed for comfortable everyday wear.',
                    'regular_price' => 119.00,
                    'sale_price' => 99.00,
                    'status' => 'active',
                    'is_featured' => true,
                    'seo_title' => 'Linen Midi Dress',
                    'seo_description' => 'Shop the Linen Midi Dress from OriLove.',
                    'values' => [
                        'color' => ['oatmeal', 'olive'],
                        'size' => ['s', 'm', 'l'],
                        'material' => ['linen'],
                        'style' => ['classic-wrap'],
                    ],
                    'quantity' => 12,
                    'unit_cost' => 55.00,
                ],
                [
                    'category_id' => $shoes->id,
                    'name' => 'City Leather Loafer',
                    'slug' => 'city-leather-loafer',
                    'sku' => 'ORI-DEMO-LOF-001',
                    'brand' => 'OriLove',
                    'short_description' => 'A polished slip-on loafer for everyday outfits.',
                    'description' => 'A timeless leather loafer with a cushioned sole and clean profile.',
                    'regular_price' => 99.00,
                    'sale_price' => null,
                    'status' => 'active',
                    'is_featured' => false,
                    'seo_title' => 'City Leather Loafer',
                    'seo_description' => 'Shop the City Leather Loafer from OriLove.',
                    'values' => [
                        'color' => ['black'],
                    ],
                    'quantity' => 6,
                    'unit_cost' => 45.00,
                ],
                [
                    'category_id' => $bags->id,
                    'name' => 'Weekend Canvas Tote',
                    'slug' => 'weekend-canvas-tote',
                    'sku' => 'ORI-DEMO-TOT-001',
                    'brand' => 'OriLove',
                    'short_description' => 'A roomy canvas tote for errands and weekend plans.',
                    'description' => 'A durable everyday tote with a spacious main compartment.',
                    'regular_price' => 42.00,
                    'sale_price' => null,
                    'status' => 'active',
                    'is_featured' => false,
                    'seo_title' => 'Weekend Canvas Tote',
                    'seo_description' => 'Shop the Weekend Canvas Tote from OriLove.',
                    'values' => [
                        'color' => ['olive', 'oatmeal'],
                        'size' => ['one-size'],
                        'material' => ['canvas'],
                    ],
                    'quantity' => 14,
                    'unit_cost' => 18.00,
                ],
                [
                    'category_id' => $clothing->id,
                    'name' => 'Everyday Cotton Tee',
                    'slug' => 'everyday-cotton-tee',
                    'sku' => 'ORI-DEMO-TEE-001',
                    'brand' => 'OriLove',
                    'short_description' => 'A soft cotton tee with a comfortable regular fit.',
                    'description' => 'An easy-to-style cotton t-shirt made for daily wear.',
                    'regular_price' => 29.00,
                    'sale_price' => null,
                    'status' => 'active',
                    'is_featured' => false,
                    'seo_title' => 'Everyday Cotton Tee',
                    'seo_description' => 'Shop the Everyday Cotton Tee from OriLove.',
                    'values' => [
                        'color' => ['black', 'olive', 'oatmeal'],
                        'size' => ['s', 'm', 'l'],
                        'material' => ['cotton'],
                        'style' => ['regular-fit'],
                    ],
                    'quantity' => 25,
                    'unit_cost' => 9.00,
                ],
                [
                    'category_id' => $bags->id,
                    'name' => 'Mini Crossbody Bag',
                    'slug' => 'mini-crossbody-bag',
                    'sku' => 'ORI-DEMO-CBG-001',
                    'brand' => 'OriLove',
                    'short_description' => 'A compact crossbody bag for daily essentials.',
                    'description' => 'A lightweight crossbody bag with an adjustable strap and zip closure.',
                    'regular_price' => 58.00,
                    'sale_price' => 49.00,
                    'status' => 'active',
                    'is_featured' => true,
                    'seo_title' => 'Mini Crossbody Bag',
                    'seo_description' => 'Shop the Mini Crossbody Bag from OriLove.',
                    'values' => [
                        'color' => ['black', 'olive'],
                        'size' => ['one-size'],
                        'material' => ['recycled-nylon'],
                    ],
                    'quantity' => 10,
                    'unit_cost' => 24.00,
                ],
                [
                    'category_id' => $shoes->id,
                    'name' => 'Low-top Everyday Sneakers',
                    'slug' => 'low-top-everyday-sneakers',
                    'sku' => 'ORI-DEMO-SNK-001',
                    'brand' => 'OriLove',
                    'short_description' => 'Lightweight low-top sneakers for everyday comfort.',
                    'description' => 'A versatile low-top sneaker with a cushioned footbed and flexible sole.',
                    'regular_price' => 79.00,
                    'sale_price' => null,
                    'status' => 'active',
                    'is_featured' => false,
                    'seo_title' => 'Low-top Everyday Sneakers',
                    'seo_description' => 'Shop the Low-top Everyday Sneakers from OriLove.',
                    'values' => [
                        'color' => ['black', 'oatmeal'],
                        'material' => ['recycled-polyester'],
                    ],
                    'quantity' => 8,
                    'unit_cost' => 38.00,
                ],
                [
                    'category_id' => $accessories->id,
                    'name' => 'Ribbed Knit Beanie',
                    'slug' => 'ribbed-knit-beanie',
                    'sku' => 'ORI-DEMO-BNE-001',
                    'brand' => 'OriLove',
                    'short_description' => 'A cozy ribbed beanie in versatile neutral shades.',
                    'description' => 'A soft wool-blend beanie with a classic ribbed knit finish.',
                    'regular_price' => 32.00,
                    'sale_price' => null,
                    'status' => 'active',
                    'is_featured' => false,
                    'seo_title' => 'Ribbed Knit Beanie',
                    'seo_description' => 'Shop the Ribbed Knit Beanie from OriLove.',
                    'values' => [
                        'color' => ['black', 'oatmeal'],
                        'size' => ['one-size'],
                        'material' => ['wool-blend'],
                    ],
                    'quantity' => 18,
                    'unit_cost' => 11.00,
                ],
            ];

            $seedProducts = [];

            foreach ($productDefinitions as $definition) {
                $values = $definition['values'];
                $quantity = $definition['quantity'];
                $unitCost = $definition['unit_cost'];
                unset($definition['values'], $definition['quantity'], $definition['unit_cost']);
                $product = Product::query()->firstOrCreate(
                    ['sku' => $definition['sku']],
                    $definition,
                );
                $valueIds = [];

                foreach ($values as $attributeSlug => $valueSlugs) {
                    foreach ($valueSlugs as $valueSlug) {
                        $valueIds[] = $attributeValues[$attributeSlug][$valueSlug]->id;
                    }
                }

                $product->attributeValues()->syncWithoutDetaching($valueIds);
                $seedProducts[$product->sku] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_cost' => $unitCost,
                ];
            }

            $purchaseSubtotal = array_sum(array_map(
                fn (array $item): int => (int) round($item['quantity'] * $item['unit_cost'] * 100),
                $seedProducts,
            ));
            $purchase = Purchase::query()->firstOrCreate(
                ['reference_number' => 'SEED-DEMO-OPENING-STOCK'],
                [
                    'supplier_id' => $supplier->id,
                    'warehouse_id' => $warehouse->id,
                    'status' => 'confirmed',
                    'purchased_at' => now()->toDateString(),
                    'subtotal' => number_format($purchaseSubtotal / 100, 2, '.', ''),
                    'discount' => '0.00',
                    'total' => number_format($purchaseSubtotal / 100, 2, '.', ''),
                    'notes' => 'Seeded opening stock for the sample catalog.',
                ],
            );

            $inventory = app(InventoryService::class);

            foreach ($seedProducts as $item) {
                $lineTotal = $item['quantity'] * $item['unit_cost'];
                $purchaseItem = $purchase->items()->firstOrCreate(
                    ['product_id' => $item['product']->id],
                    [
                        'quantity' => $item['quantity'],
                        'unit_cost' => number_format($item['unit_cost'], 2, '.', ''),
                        'discount' => '0.00',
                        'line_total' => number_format($lineTotal, 2, '.', ''),
                    ],
                );

                if ($purchaseItem->wasRecentlyCreated) {
                    $inventory->increase(
                        $item['product'],
                        $warehouse,
                        $item['quantity'],
                        'purchase',
                        $purchase,
                        null,
                        'Initial sample inventory.',
                    );
                }
            }

            $discountInCents = (int) round((float) $purchase->discount * 100);
            $purchase->update([
                'subtotal' => number_format($purchaseSubtotal / 100, 2, '.', ''),
                'total' => number_format(($purchaseSubtotal - $discountInCents) / 100, 2, '.', ''),
            ]);
        });
    }
}
