<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InventoryItem>
 */
class InventoryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Electronics', 'Clothing', 'Furniture', 'Books', 'Home Appliances',
            'Toys', 'Sports', 'Beauty', 'Food', 'Beverages',
            'Medicine', 'Office Supplies', 'Garden Tools', 'Sports Equipment', 'Electrical Appliances'
        ];

        $brands = [
            'Samsung', 'LG', 'Sony', 'Apple', 'Nokia',
            'Huawei', 'Xiaomi', 'Adidas', 'Nike', 'Puma',
            'Coca Cola', 'Pepsi', 'Nestle', 'Cadbury', 'Mars'
        ];

        $itemName = fake()->randomElement($categories) . ' - ' . fake()->randomElement($brands) . ' ' . fake()->word();

        return [
            'name' => $itemName,
            'sku' => strtoupper(fake()->bothify('??-####-??')),
            'price' => fake()->randomFloat(2, 10, 10000),
        ];
    }
} 