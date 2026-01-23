<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class InventoryItemResource extends BaseResource
{
    protected static string $collectionKey = 'items';

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Only compute warehouse-specific quantity on warehouse inventory endpoints.
        $warehouseId = $request->route('warehouseId') ?? $request->route('warehouse_id');

        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'sku' => $this->sku,
            'price' => $this->price,
            'total_stocks' => $this->total_stock,
            //'is_low_stock' => $this->isLowStock(),
            //'stocks' => StockResource::collection($this->whenLoaded('stocks')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];

        if ($warehouseId !== null) {
            // Repository eager-loads stocks filtered to this warehouse only.
            $stock = $this->whenLoaded('stocks', function () use ($warehouseId) {
                return $this->stocks->firstWhere('warehouse_id', (int) $warehouseId) ?? $this->stocks->first();
            });

            $data['warehouse_quantity'] = $stock ? (int) $stock->quantity : 0;
        }

        return $data;
    }
}
