<?php

namespace Tests\Feature;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopFiltersTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_combines_category_price_color_and_size_filters(): void
    {
        $clothing = Category::factory()->create(['title' => 'Clothing', 'slug' => 'clothing']);
        $accessories = Category::factory()->create(['title' => 'Accessories', 'slug' => 'accessories']);
        $color = Attribute::factory()->create(['name' => 'Color', 'slug' => 'color']);
        $size = Attribute::factory()->create(['name' => 'Size', 'slug' => 'size']);
        $black = AttributeValue::factory()->create(['attribute_id' => $color->id, 'value' => 'Black', 'slug' => 'black']);
        $large = AttributeValue::factory()->create(['attribute_id' => $size->id, 'value' => 'Large', 'slug' => 'large']);

        $shirt = Product::factory()->create([
            'category_id' => $clothing->id,
            'name' => 'Filtered Shirt',
            'regular_price' => 100,
            'sale_price' => 75,
        ]);
        $bag = Product::factory()->create([
            'category_id' => $accessories->id,
            'name' => 'Filtered Bag',
            'regular_price' => 75,
        ]);
        $wrongColor = Product::factory()->create([
            'category_id' => $clothing->id,
            'name' => 'Different Color Shirt',
            'regular_price' => 75,
        ]);
        $tooExpensive = Product::factory()->create([
            'category_id' => $accessories->id,
            'name' => 'Expensive Shirt',
            'regular_price' => 120,
        ]);

        $shirt->attributeValues()->attach([$black->id, $large->id]);
        $bag->attributeValues()->attach([$black->id, $large->id]);
        $wrongColor->attributeValues()->attach($large->id);
        $tooExpensive->attributeValues()->attach([$black->id, $large->id]);

        $this->assertTrue($shirt->attributeValues()->where('attribute_values.slug', 'black')->exists());
        $this->assertSame('75.00', $shirt->fresh()->sale_price);
        $this->get(route('shop', [
            'color' => [$black->slug],
            'size' => [$large->slug],
        ]))
            ->assertOk()
            ->assertSee($shirt->name);

        $this->get(route('shop', [
            'category' => [$clothing->slug, $accessories->slug],
            'color' => [$black->slug],
            'size' => [$large->slug],
        ]))
            ->assertOk()
            ->assertSee($shirt->name)
            ->assertSee($bag->name);

        $this->get(route('shop', ['min_price' => 70]))
            ->assertOk()
            ->assertSee($shirt->name)
            ->assertSee($bag->name);

        $this->get(route('shop', ['max_price' => 80]))
            ->assertOk()
            ->assertSee($shirt->name)
            ->assertSee($bag->name);

        $this->get(route('shop', [
            'color' => [$black->slug],
            'size' => [$large->slug],
            'min_price' => 70,
            'max_price' => 80,
        ]))
            ->assertOk()
            ->assertSee($shirt->name)
            ->assertSee($bag->name)
            ->assertDontSee($tooExpensive->name);

        $this->get(route('shop', [
            'category' => [$clothing->slug, $accessories->slug],
            'color' => [$black->slug],
            'size' => [$large->slug],
            'min_price' => 70,
            'max_price' => 80,
        ]))
            ->assertOk()
            ->assertSee($shirt->name)
            ->assertSee($bag->name)
            ->assertDontSee($wrongColor->name)
            ->assertDontSee($tooExpensive->name);
    }
}
