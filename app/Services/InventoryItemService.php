<?php

namespace App\Services;

use App\Repositories\InventoryItemRepository;
use App\Models\InventoryItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class InventoryItemService
{
    protected $inventoryItemRepository;

    public function __construct(InventoryItemRepository $inventoryItemRepository)
    {
        $this->inventoryItemRepository = $inventoryItemRepository;
    }

    /**
     * List inventory items with optional filters (cached).
     */
    public function listItems(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $page = request()->get('page', 1);
        $cacheKey = 'inventory_items_' . md5(json_encode($filters) . "_{$perPage}_{$page}");

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($filters, $perPage) {
            return $this->inventoryItemRepository->list($filters, $perPage);
        });
    }



    /**
     * Get inventory item by ID
     */
    public function getItem(int $id): ?InventoryItem
    {
        $cacheKey = "inventory_item_{$id}";

        return Cache::remember($cacheKey, 300, function () use ($id) {
            return $this->inventoryItemRepository->findById($id);
        });
    }

    /**
     * Create new inventory item
     */
    public function createItem(array $data): InventoryItem
    {
        $item = $this->inventoryItemRepository->create($data);

        // Clear cache
        $this->clearCache();

        return $item;
    }

    /**
     * Update inventory item
     */
    public function updateItem(int $id, array $data)
    {
        $item = $this->inventoryItemRepository->findById($id);

        if (!$item) {
            return [];
        }

        $updated = $this->inventoryItemRepository->update($item, $data);

        if ($updated) {
            // Clear cache
            $this->clearCache();
        }

        return $updated;
    }

    /**
     * Delete inventory item
     */
    public function deleteItem(int $id): bool
    {
        $item = $this->inventoryItemRepository->findById($id);

        if (!$item) {
            return false;
        }

        $deleted = $this->inventoryItemRepository->delete($item);

        if ($deleted) {
            // Clear cache
            $this->clearCache();
        }

        return $deleted;
    }

    /**
     * Get warehouse inventory with caching
     */
    public function getWarehouseInventory(int $warehouseId, int $perPage = 10, array $filters = []): LengthAwarePaginator
    {
        $page = request()->get('page', 1);
        $cacheKey = 'warehouse_inventory_' . md5(json_encode($filters) . "_{$warehouseId}_{$perPage}_{$page}");

        return Cache::remember($cacheKey, 300, function () use ($warehouseId, $perPage, $filters) {
            return $this->inventoryItemRepository->getItemsByWarehouseFiltered($warehouseId, $filters, $perPage);
        });
    }

    /**
     * Clear all inventory cache
     */
    private function clearCache(): void
    {
        Cache::forget('low_stock_items');
        Cache::flush();
    }
}
