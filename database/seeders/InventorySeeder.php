<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Warehouse::query()->update(['is_default' => false]);

        Warehouse::query()->firstOrCreate(
            ['code' => 'MAIN'],
            [
                'name' => 'Main Store',
                'address' => null,
                'allow_negative_stock' => false,
                'is_default' => true,
            ],
        )->update(['is_default' => true]);
    }
}
