<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Clothing', 'Shoes', 'Bags', 'Accessories', 'Dresses'] as $title) {
            Category::firstOrCreate(
                ['slug' => Str::slug($title)],
                ['title' => $title],
            );
        }
    }
}
