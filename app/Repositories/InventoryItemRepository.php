<?php

namespace App\Repositories;

use App\Http\Resources\StockResource;
use App\Models\InventoryItem;
use App\Models\Stock;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class InventoryItemRepository
{
    protected $model;

    public function __construct(InventoryItem $inventoryItem)
    {
        $this->model = $inventoryItem;
    }

    /**
     * List inventory items with optional filters.
     *
     * Supported filters:
     * - search: string (matches name or sku)
     * - min_price: numeric
     * - max_price: numeric
     * - warehouse_id: int (only items that exist in that warehouse)
     */
    public function list(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = InventoryItem::with(['stocks.warehouse']);

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('sku', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== null && $filters['min_price'] !== '') {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== null && $filters['max_price'] !== '') {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['warehouse_id'])) {
            $query->whereHas('stocks', function ($q) use ($filters) {
                $q->where('warehouse_id', $filters['warehouse_id']);
            });
        }

        return $query->paginate($perPage);
    }



    /**
     * Get inventory item by ID
     */
    public function findById(int $id): ?InventoryItem
    {
        return $this->model->with('stocks.warehouse')->find($id);
    }

    /**
     * Alias for controllers that expect this method name.
     */
    public function findByIdWithStocks(int $id): ?InventoryItem
    {
        return $this->findById($id);
    }

    /**
     * Create new inventory item
     */
    public function create(array $data): InventoryItem
    {
        return $this->model->create($data);
    }

    /**
     * Update inventory item
     */
    public function update(InventoryItem $item, array $data)
    {
        $item->update($data);
        return $item->refresh();
    }

    /**
     * Delete inventory item
     */
    public function delete(InventoryItem $item): bool
    {
        return $item->delete();
    }

    /**
     * Get low stock items
     */
    public function getLowStockItems(): Collection
    {
        return $this->model->with('stocks')
            ->get()
            ->filter(function ($item) {
                return $item->isLowStock();
            });
    }

    /**
     * Get items by warehouse with search & filters.
     *
     * Supported filters:
     * - search: string (matches name or sku)
     * - min_price: numeric
     * - max_price: numeric
     * - low_stock_only: bool (quantity < 10 in this warehouse)
     */
    public function getItemsByWarehouseFiltered(int $warehouseId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->model
            ->whereHas('stocks', function ($q) use ($warehouseId) {
                $q->where('warehouse_id', $warehouseId);
            })
            ->with(['stocks' => function ($q) use ($warehouseId) {
                // Return stocks for the requested warehouse only
                $q->where('warehouse_id', $warehouseId);
            }]);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== null && $filters['min_price'] !== '') {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== null && $filters['max_price'] !== '') {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['low_stock_only'])) {
            $query->whereHas('stocks', function ($q) use ($warehouseId) {
                $q->where('warehouse_id', $warehouseId)
                    ->where('quantity', '<', 10);
            });
        }

        return $query->paginate($perPage);
    }
}
