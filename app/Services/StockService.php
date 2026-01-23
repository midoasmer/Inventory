<?php

namespace App\Services;

use App\Events\LowStockDetected;
use App\Models\Stock;
use App\Models\InventoryItem;
use App\Models\StockTransfer;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StockService
{

    /**
     * Add stock to warehouse
     */
    public function addStock(int $warehouseId, int $inventoryItemId, int $quantity): bool
    {
        try {
            DB::beginTransaction();

            // Check if warehouse and inventory item exist
            $warehouse = Warehouse::find($warehouseId);
            $inventoryItem = InventoryItem::find($inventoryItemId);

            if (!$warehouse || !$inventoryItem) {
                return false;
            }

            $stock = Stock::where('warehouse_id', $warehouseId)
                ->where('inventory_item_id', $inventoryItemId)
                ->first();

            if ($stock) {
                $stock->increment('quantity', $quantity);
            } else {
                Stock::create([
                    'warehouse_id' => $warehouseId,
                    'inventory_item_id' => $inventoryItemId,
                    'quantity' => $quantity,
                ]);
            }

// low stock notification event fire from booted function in stock model

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error adding stock: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Transfer stock between warehouses
     */
    public function transferStock(int $fromWarehouseId, int $toWarehouseId, int $inventoryItemId, int $quantity): bool
    {
        try {
            DB::beginTransaction();

            // Check if warehouses and inventory item exist
            $fromWarehouse = Warehouse::find($fromWarehouseId);
            $toWarehouse = Warehouse::find($toWarehouseId);
            $inventoryItem = InventoryItem::find($inventoryItemId);

            if (!$fromWarehouse || !$toWarehouse || !$inventoryItem) {
                return false;
            }

            // Check if source warehouse has enough stock
            $sourceStock = Stock::where('warehouse_id', $fromWarehouseId)
                ->where('inventory_item_id', $inventoryItemId)
                ->first();

            if (!$sourceStock || $sourceStock->quantity < $quantity) {
                throw new \Exception('Not enough stock available.');
            }

            // Remove from source warehouse
            $sourceStock->quantity -= $quantity;
            $sourceStock->save();

            $destinationStock = Stock::where('warehouse_id', $toWarehouseId)
                ->where('inventory_item_id', $inventoryItemId)
                ->first();

            if ($destinationStock) {
                $destinationStock->increment('quantity', $quantity);
            } else {
                Stock::create([
                    'warehouse_id' => $toWarehouseId,
                    'inventory_item_id' => $inventoryItemId,
                    'quantity' => $quantity,
                ]);
            }


            StockTransfer::create([
                'from_warehouse_id' => $fromWarehouseId,
                'to_warehouse_id' => $toWarehouseId,
                'inventory_item_id' => $inventoryItemId,
                'quantity' => $quantity,
            ]);
// low stock notification event fire from booted function in stock model

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error transferring stock: ' . $e->getMessage());
            return false;
        }
    }

}
