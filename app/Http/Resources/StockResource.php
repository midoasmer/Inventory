<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class StockResource extends BaseResource
{
    protected static string $collectionKey = 'stocks';

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'warehouse_id' => $this->warehouse_id,
            'inventory_item_id' => $this->inventory_item_id,
            'quantity' => $this->quantity,
            'warehouse' => new WarehouseResource($this->whenLoaded('warehouse')),
            'inventory_item' => new InventoryItemResource($this->whenLoaded('inventoryItem')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
