<?php

namespace App\Services;

use App\Repositories\WarehouseRepository;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class WarehouseService
{
    protected $warehouseRepository;

    public function __construct(WarehouseRepository $warehouseRepository)
    {
        $this->warehouseRepository = $warehouseRepository;
    }


    /**
     * List warehouses with optional filters.
     */
    public function listWarehouses(array $filters = [], int $perPage = 10)
    {
        return $this->warehouseRepository->list($filters, $perPage);
    }


    public function getWarehouse(int $id): ?Warehouse
    {
        return $this->warehouseRepository->findById($id);
    }


    public function createWarehouse(array $data)
    {
        return $this->warehouseRepository->create($data);
    }


    public function updateWarehouse(int $id, array $data)
    {
        $warehouse = $this->warehouseRepository->findById($id);

        if (!$warehouse) {
            return [];
        }

        return $this->warehouseRepository->update($warehouse, $data);
    }


    public function deleteWarehouse(int $id)
    {
        $warehouse = $this->warehouseRepository->findById($id);

        if (!$warehouse) {
            return false;
        }

        return $this->warehouseRepository->delete($warehouse);
    }

}
