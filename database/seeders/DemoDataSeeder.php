<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Create demo users
        $this->createDemoUsers();

        // Create demo warehouses
        $this->createDemoWarehouses();

        // Create demo inventory items
        $this->createDemoInventoryItems();

        // Create demo stock data
        $this->createDemoStocks();

    }

    private function createDemoUsers()
    {
        $users = [
            [
                'name' => 'Ahmed Mohamed',
                'email' => 'ahmed@example.com',
                'password' => bcrypt('password'),
            ],
            [
                'name' => 'Fatima Ali',
                'email' => 'fatima@example.com',
                'password' => bcrypt('password'),
            ],
            [
                'name' => 'Mohamed Hassan',
                'email' => 'mohamed@example.com',
                'password' => bcrypt('password'),
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }

        $this->command->info('Created 3 demo users');
    }

    private function createDemoWarehouses()
    {
        $warehouses = [
            [
                'name' => 'Main Warehouse Cairo',
                'location' => 'New Cairo, Industrial Zone',
            ],
            [
                'name' => 'Alexandria Warehouse',
                'location' => 'Alexandria, El Max District',
            ],
            [
                'name' => 'Giza Warehouse',
                'location' => 'Giza, 6th October City',
            ],
            [
                'name' => 'Assiut Warehouse',
                'location' => 'Assiut, Industrial Zone',
            ],
            [
                'name' => 'Aswan Warehouse',
                'location' => 'Aswan, Industrial District',
            ],
        ];

        foreach ($warehouses as $warehouseData) {
            Warehouse::create($warehouseData);
        }

        // Create 15 additional random warehouses
        Warehouse::factory(15)->create();

        $this->command->info('Created 20 warehouses');
    }

    private function createDemoInventoryItems()
    {
        $items = [
            [
                'name' => 'Samsung Galaxy S23 Phone',
                'sku' => 'PHN-SAMS-S23',
                'price' => 15000.00,
            ],
            [
                'name' => 'Dell XPS 13 Laptop',
                'sku' => 'LAP-DELL-XPS13',
                'price' => 25000.00,
            ],
            [
                'name' => 'Apple AirPods Pro',
                'sku' => 'AUD-APPLE-AIRPODS',
                'price' => 3500.00,
            ],
            [
                'name' => 'Apple Watch Series 8',
                'sku' => 'WAT-APPLE-S8',
                'price' => 8000.00,
            ],
            [
                'name' => 'iPad Pro 12.9 Tablet',
                'sku' => 'TAB-APPLE-IPAD12',
                'price' => 18000.00,
            ],
            [
                'name' => 'Canon EOS R5 Camera',
                'sku' => 'CAM-CANON-R5',
                'price' => 45000.00,
            ],
            [
                'name' => 'HP LaserJet Pro Printer',
                'sku' => 'PRN-HP-LASER',
                'price' => 3000.00,
            ],
            [
                'name' => 'Shure SM7B Microphone',
                'sku' => 'MIC-SHURE-SM7B',
                'price' => 5000.00,
            ],
            [
                'name' => 'Samsung 32-inch Monitor',
                'sku' => 'MON-SAMS-32',
                'price' => 4000.00,
            ],
            [
                'name' => 'Corsair K70 Mechanical Keyboard',
                'sku' => 'KEY-CORS-K70',
                'price' => 2000.00,
            ],
        ];

        foreach ($items as $itemData) {
            InventoryItem::create($itemData);
        }

        // Create 40 additional random items
        InventoryItem::factory(40)->create();

        $this->command->info('Created 50 items');
    }

    private function createDemoStocks()
    {
        $warehouses = Warehouse::all();
        $inventoryItems = InventoryItem::all();

        foreach ($warehouses as $warehouse) {
            // For each warehouse, add stock for 15-35 random items
            $randomItems = $inventoryItems->random(rand(15, 35));

            foreach ($randomItems as $item) {
                Stock::create([
                    'warehouse_id' => $warehouse->id,
                    'inventory_item_id' => $item->id,
                    'quantity' => rand(0, 500),
                ]);
            }
        }

        $this->command->info('Created stock data for all warehouses');
    }
}
