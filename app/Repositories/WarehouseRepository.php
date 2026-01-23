<?php

namespace App\Repositories;

use App\Models\Warehouse;
use Illuminate\Pagination\LengthAwarePaginator;

class WarehouseRepository
{
    protected $warehouse;

    public function __construct(Warehouse $warehouse)
    {
        $this->warehouse = $warehouse;
    }


    /**
     * List warehouses with optional filters.
     *
     * Supported filters:
     * - search: string (matches name or location)
     */
    public function list(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->warehouse->newQuery();

        $search = $filters['search'] ?? null;
        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }



    public function findById(int $id)
    {
        return $this->warehouse->find($id);
    }


    public function create(array $data)
    {
        return $this->warehouse->create($data);
    }


    public function update(Warehouse $warehouse, array $data)
    {
        $warehouse->update($data);
        return $warehouse->refresh();
    }


    public function delete(Warehouse $warehouse)
    {
        return $warehouse->delete();
    }

}
