<?php

namespace Tests\Feature\Database\Seeders;

use App\Models\Category;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_repeated_demo_seeding_creates_ten_stocked_products_without_duplicates(): void
    {
        $this->seed(DemoDataSeeder::class);
        $this->seed(DemoDataSeeder::class);

        $dressesCategoryId = Category::query()->where('slug', 'dresses')->value('id');

        $this->assertDatabaseCount('products', 10);
        $this->assertDatabaseHas('categories', [
            'title' => 'Dresses',
            'slug' => 'dresses',
        ]);
        $this->assertDatabaseHas('products', [
            'sku' => 'ORI-DEMO-DRE-001',
            'category_id' => $dressesCategoryId,
            'stock_quantity' => 12,
        ]);
        $this->assertDatabaseCount('purchase_items', 10);
        $this->assertDatabaseCount('stock_movements', 10);
    }
}
