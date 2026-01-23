<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Warehouse>
 */
class WarehouseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cities = [
            'Cairo', 'Alexandria', 'Giza', 'Shubra El Kheima', 'Port Said',
            'Suez', 'Damietta', 'Mansoura', 'Tanta', 'Zagazig',
            'Benha', 'Assiut', 'Sohag', 'Qena', 'Luxor',
            'Aswan', 'Minya', 'Beni Suef', 'Faiyum', 'New Valley'
        ];

        $warehouseTypes = [
            'Main Warehouse', 'Branch Warehouse', 'Distribution Center', 'Storage Facility',
            'Logistics Center', 'Regional Warehouse', 'Local Warehouse', 'Temporary Warehouse'
        ];

        return [
            'name' => fake()->randomElement($warehouseTypes) . ' ' . fake()->randomElement($cities),
            'location' => fake()->address(),
        ];
    }
} 