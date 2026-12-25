<?php

namespace Tests\Feature;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductAttributeImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_value_images_are_isolated_and_can_be_replaced_or_removed(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();
        $color = Attribute::factory()->create(['name' => 'Color', 'type' => 'color']);
        $blue = AttributeValue::factory()->create([
            'attribute_id' => $color->id,
            'value' => 'Blue',
            'slug' => 'blue',
        ]);

        $firstResponse = $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Blue Jacket One',
            'slug' => 'blue-jacket-one',
            'sku' => 'BLUE-ONE',
            'regular_price' => '80.00',
            'low_stock_threshold' => 5,
            'status' => 'active',
            'attribute_values' => [$blue->id],
            'attribute_images' => [$blue->id => UploadedFile::fake()->image('blue-one.png')],
        ]);
        $firstResponse->assertSessionHasNoErrors();
        $firstProduct = Product::query()->where('slug', 'blue-jacket-one')->firstOrFail();
        $firstResponse->assertRedirect(route('admin.products.show', $firstProduct));

        $secondResponse = $this->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Blue Jacket Two',
            'slug' => 'blue-jacket-two',
            'sku' => 'BLUE-TWO',
            'regular_price' => '90.00',
            'low_stock_threshold' => 5,
            'status' => 'active',
            'attribute_values' => [$blue->id],
            'attribute_images' => [$blue->id => UploadedFile::fake()->image('blue-two.png')],
        ]);
        $secondResponse->assertSessionHasNoErrors();
        $secondProduct = Product::query()->where('slug', 'blue-jacket-two')->firstOrFail();
        $secondResponse->assertRedirect(route('admin.products.show', $secondProduct));

        $firstImagePath = DB::table('attribute_value_product')
            ->where('product_id', $firstProduct->id)
            ->where('attribute_value_id', $blue->id)
            ->value('image_path');
        $secondImagePath = DB::table('attribute_value_product')
            ->where('product_id', $secondProduct->id)
            ->where('attribute_value_id', $blue->id)
            ->value('image_path');

        $this->assertIsString($firstImagePath);
        $this->assertIsString($secondImagePath);
        $this->assertNotSame($firstImagePath, $secondImagePath);
        Storage::disk('public')->assertExists($firstImagePath);
        Storage::disk('public')->assertExists($secondImagePath);

        $replacementResponse = $this->put(route('admin.products.update', $firstProduct), [
            'category_id' => $category->id,
            'name' => $firstProduct->name,
            'slug' => $firstProduct->slug,
            'sku' => $firstProduct->sku,
            'regular_price' => $firstProduct->regular_price,
            'low_stock_threshold' => $firstProduct->low_stock_threshold,
            'status' => $firstProduct->status,
            'attribute_values' => [$blue->id],
            'attribute_images' => [$blue->id => UploadedFile::fake()->image('blue-replacement.png')],
        ]);
        $replacementResponse->assertSessionHasNoErrors();
        $replacementResponse->assertRedirect(route('admin.products.show', $firstProduct));

        $replacementImagePath = DB::table('attribute_value_product')
            ->where('product_id', $firstProduct->id)
            ->where('attribute_value_id', $blue->id)
            ->value('image_path');

        $this->assertNotSame($firstImagePath, $replacementImagePath);
        Storage::disk('public')->assertMissing($firstImagePath);
        Storage::disk('public')->assertExists($replacementImagePath);
        Storage::disk('public')->assertExists($secondImagePath);

        $removeResponse = $this->put(route('admin.products.update', $firstProduct), [
            'category_id' => $category->id,
            'name' => $firstProduct->name,
            'slug' => $firstProduct->slug,
            'sku' => $firstProduct->sku,
            'regular_price' => $firstProduct->regular_price,
            'low_stock_threshold' => $firstProduct->low_stock_threshold,
            'status' => $firstProduct->status,
            'attribute_values' => [$blue->id],
            'remove_attribute_images' => [$blue->id],
        ]);
        $removeResponse->assertSessionHasNoErrors();
        $removeResponse->assertRedirect(route('admin.products.show', $firstProduct));

        $this->assertNull(DB::table('attribute_value_product')
            ->where('product_id', $firstProduct->id)
            ->where('attribute_value_id', $blue->id)
            ->value('image_path'));
        Storage::disk('public')->assertMissing($replacementImagePath);
        Storage::disk('public')->assertExists($secondImagePath);
    }

    public function test_cart_uses_selected_color_image_and_falls_back_to_product_gallery(): void
    {
        Storage::fake('public');

        $color = Attribute::factory()->create(['name' => 'Color', 'type' => 'color']);
        $blue = AttributeValue::factory()->create([
            'attribute_id' => $color->id,
            'value' => 'Blue',
            'slug' => 'blue',
        ]);
        $red = AttributeValue::factory()->create([
            'attribute_id' => $color->id,
            'value' => 'Red',
            'slug' => 'red',
        ]);
        $variantProduct = Product::factory()->create(['name' => 'Blue Variant Coat']);
        $galleryProduct = Product::factory()->create(['name' => 'Red Gallery Coat']);
        $variantProduct->attributeValues()->attach($blue, ['image_path' => 'product-attribute-values/blue-coat.png']);
        $galleryProduct->attributeValues()->attach($red, ['image_path' => null]);
        $galleryProduct->images()->create([
            'path' => 'products/red-coat-main.png',
            'sort_order' => 0,
            'is_primary' => true,
        ]);

        $this->withSession([
            'cart' => [
                'blue-coat' => [
                    'product_id' => $variantProduct->id,
                    'quantity' => 1,
                    'options' => [$color->id => $blue->id],
                ],
                'red-coat' => [
                    'product_id' => $galleryProduct->id,
                    'quantity' => 1,
                    'options' => [$color->id => $red->id],
                ],
            ],
        ])->get(route('cart'))
            ->assertOk()
            ->assertSee('product-attribute-values/blue-coat.png', false)
            ->assertSee('products/red-coat-main.png', false)
            ->assertSee('Blue Variant Coat')
            ->assertSee('Red Gallery Coat');
    }

    public function test_product_gallery_keeps_primary_image_and_includes_color_variant_images(): void
    {
        Warehouse::factory()->create(['is_default' => true]);
        $color = Attribute::factory()->create(['name' => 'Color', 'type' => 'color']);
        $blue = AttributeValue::factory()->create([
            'attribute_id' => $color->id,
            'value' => 'Blue',
        ]);
        $red = AttributeValue::factory()->create([
            'attribute_id' => $color->id,
            'value' => 'Red',
        ]);
        $product = Product::factory()->create(['name' => 'Gallery Coat']);
        $product->images()->create([
            'path' => 'products/gallery-coat.png',
            'sort_order' => 0,
            'is_primary' => true,
        ]);
        $product->attributeValues()->attach($blue, ['image_path' => 'product-attribute-values/blue-coat.png']);
        $product->attributeValues()->attach($red, ['image_path' => 'product-attribute-values/red-coat.png']);

        $mainImageUrl = Storage::disk('public')->url('products/gallery-coat.png');
        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('Show product image 3')
            ->assertSee('Show product image 2')
            ->assertSee('Previous product image')
            ->assertSee('Next product image')
            ->assertSee('src="'.$mainImageUrl.'" alt="Gallery Coat"', false)
            ->assertSee('data-variant-name="Color"', false)
            ->assertDontSee(' checked', false)
            ->assertSee(Storage::disk('public')->url('product-attribute-values/blue-coat.png'), false)
            ->assertSee(Storage::disk('public')->url('product-attribute-values/red-coat.png'), false);
    }
}
