<?php

namespace Tests\Feature;

use App\Models\AttributeValue;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_blade_header_and_footer(): void
    {
        $this->get('http://localhost/')
            ->assertOk()
            ->assertSee('<header class="site-header">', false)
            ->assertSee('<footer class="site-footer">', false)
            ->assertDontSee('data-site-header', false)
            ->assertDontSee('data-site-footer', false)
            ->assertDontSee('assets/js/layout.js', false);
    }

    public function test_products_without_options_show_add_to_cart_on_homepage_and_shop(): void
    {
        $product = Product::factory()->create([
            'name' => 'Simple Layer',
            'regular_price' => 123.45,
            'stock_quantity' => 8,
        ]);

        foreach ([route('home'), route('shop')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('৳123.45')
                ->assertSee('VIEW DETAILS')
                ->assertSee('ADD TO CART')
                ->assertSee('action="'.route('cart.items.store', $product).'"', false)
                ->assertSee('name="quantity" value="1"', false);
        }
    }

    public function test_products_with_options_link_to_option_selection_on_homepage_and_shop(): void
    {
        $product = Product::factory()->create(['name' => 'Variant Layer']);
        $product->attributeValues()->attach(AttributeValue::factory()->create());

        foreach ([route('home'), route('shop')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('VIEW DETAILS')
                ->assertSee('CHOOSE OPTIONS')
                ->assertSee(route('products.show', $product->slug), false)
                ->assertDontSee('action="'.route('cart.items.store', $product).'"', false);
        }
    }
}
