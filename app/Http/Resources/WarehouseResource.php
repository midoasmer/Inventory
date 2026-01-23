<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class WarehouseResource extends BaseResource
{
    protected static string $collectionKey = 'warehouses';

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'location' => $this->location,
            'total_inventory_count' => $this->total_inventory_count,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
