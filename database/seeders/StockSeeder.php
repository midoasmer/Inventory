<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warehouses = Warehouse::all();
        $inventoryItems = InventoryItem::all();

        foreach ($warehouses as $warehouse) {
            $randomItems = $inventoryItems->random(rand(10, 30));
            
            foreach ($randomItems as $item) {
                Stock::create([
                    'warehouse_id' => $warehouse->id,
                    'inventory_item_id' => $item->id,
                    'quantity' => rand(0, 1000),
                ]);
            }
        }

    }
} 