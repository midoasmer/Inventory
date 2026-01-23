<?php

namespace App\Http\Controllers;

use App\Http\Requests\WarehouseRequest;
use App\Http\Resources\WarehouseResource;
use App\Repositories\WarehouseRepository;
use App\Services\WarehouseService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Warehouse Controller
 *
 * Handles all warehouse-related operations including CRUD operations and search functionality.
 *
 * @group Warehouses
 */
class WarehouseController extends Controller
{
    use ApiResponse;

    protected $warehouseService;

    public function __construct(WarehouseService $warehouseService)
    {
        $this->warehouseService = $warehouseService;

    }

    /**
     * Get all warehouses
     *
     * Retrieves a paginated list of all warehouses with optional filtering.
     *
     * @queryParam per_page integer Number of items per page. Example: 10
     * @queryParam page integer Page number. Example: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Warehouses retrieved successfully",
     *   "data": {
     *     "warehouses": [
     *       {
     *         "id": 1,
     *         "name": "Main Warehouse Cairo",
     *         "location": "New Cairo, Industrial Zone",
     *         "total_inventory_count": 150,
     *         "created_at": "2025-08-06T19:15:12.000000Z",
     *         "updated_at": "2025-08-06T19:15:12.000000Z"
     *       }
     *     ],
     *     "pagination": {
     *       "current_page": 1,
     *       "last_page": 1,
     *       "per_page": 10,
     *       "total": 1
     *     }
     *   }
     * }
     */
    public function index(Request $request)
    {
        try {
            $request->validate([
                'search' => 'nullable|string',
                'per_page' => 'integer|min:1|max:100',
            ]);

            $perPage = $request->get('per_page', 10);
            $filters = [
                'search' => $request->get('search'),
            ];

            $warehouses = $this->warehouseService->listWarehouses($filters, $perPage);

            return $this->successResponse(
                'Warehouses retrieved successfully',
                WarehouseResource::paginate($warehouses)
            );
        } catch (\Exception $e) {
            Log::error('Error retrieving warehouses: ' . $e->getMessage());
            return $this->errorResponse('Error retrieving warehouses', null, 400);
        }
    }

    /**
     * Get warehouse by ID
     *
     * Retrieves a specific warehouse by its ID.
     *
     * @urlParam id integer required The warehouse ID. Example: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Warehouse retrieved successfully",
     *   "data": {
     *     "warehouse": {
     *       "id": 1,
     *       "name": "Main Warehouse Cairo",
     *       "location": "New Cairo, Industrial Zone",
     *       "total_inventory_count": 150,
     *       "created_at": "2025-08-06T19:15:12.000000Z",
     *       "updated_at": "2025-08-06T19:15:12.000000Z"
     *     }
     *   }
     * }
     *
     * @response 404 {
     *   "success": false,
     *   "message": "Warehouse not found",
     *   "data": null
     * }
     */
    public function show($id)
    {
        try {
            $warehouse = $this->warehouseService->getWarehouse($id);

            if (!$warehouse) {
                return $this->errorResponse('Warehouse not found', null, 404);
            }

            return $this->successResponse(
                'Warehouse retrieved successfully',
                ['warehouse' => WarehouseResource::item($warehouse)]
            );
        } catch (\Exception $e) {
            Log::error('Error retrieving warehouse: ' . $e->getMessage());
            return $this->errorResponse('Error retrieving warehouse', null, 400);
        }
    }

    /**
     * Create new warehouse
     *
     * Creates a new warehouse with the provided data.
     *
     * @bodyParam name string required The warehouse name. Example: New Warehouse
     * @bodyParam location string required The warehouse location. Example: Cairo, Egypt
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Warehouse created successfully",
     *   "data": {
     *     "warehouse": {
     *       "id": 2,
     *       "name": "New Warehouse",
     *       "location": "Cairo, Egypt",
     *       "total_inventory_count": 0,
     *       "created_at": "2025-08-06T19:15:12.000000Z",
     *       "updated_at": "2025-08-06T19:15:12.000000Z"
     *     }
     *   }
     * }
     *
     * @response 422 {
     *   "success": false,
     *   "message": "The given data was invalid.",
     *   "data": {
     *     "errors": {
     *       "name": ["The name field is required."],
     *       "location": ["The location field is required."]
     *     }
     *   }
     * }
     */
    public function store(WarehouseRequest $request)
    {
        try {
            $warehouse = $this->warehouseService->createWarehouse($request->validated());

            return $this->successResponse(
                'Warehouse created successfully',
                ['warehouse' => WarehouseResource::item($warehouse)],
                201
            );
        } catch (\Exception $e) {
            Log::error('Error creating warehouse: ' . $e->getMessage());
            return $this->errorResponse('Error creating warehouse', null, 400);
        }
    }

    /**
     * Update warehouse
     *
     * Updates an existing warehouse with the provided data.
     *
     * @urlParam id integer required The warehouse ID. Example: 1
     * @bodyParam name string The warehouse name. Example: Updated Warehouse Name
     * @bodyParam location string The warehouse location. Example: Updated Location
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Warehouse updated successfully",
     *   "data": {
     *     "warehouse": {
     *       "id": 1,
     *       "name": "Updated Warehouse Name",
     *       "location": "Updated Location",
     *       "total_inventory_count": 150,
     *       "created_at": "2025-08-06T19:15:12.000000Z",
     *       "updated_at": "2025-08-06T19:15:12.000000Z"
     *     }
     *   }
     * }
     *
     * @response 404 {
     *   "success": false,
     *   "message": "Warehouse not found",
     *   "data": null
     * }
     */
    public function update(WarehouseRequest $request, $id)
    {
        try {
            $warehouse = $this->warehouseService->updateWarehouse($id, $request->validated());

            if (!$warehouse) {
                return $this->errorResponse('Warehouse not found', null, 404);
            }

            return $this->successResponse(
                'Warehouse updated successfully',
                ['warehouse' => WarehouseResource::item($warehouse)]
            );
        } catch (\Exception $e) {
            Log::error('Error updating warehouse: ' . $e->getMessage());
            return $this->errorResponse('Error updating warehouse', null, 400);
        }
    }

    /**
     * Delete warehouse
     *
     * Deletes a warehouse by its ID.
     *
     * @urlParam id integer required The warehouse ID. Example: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Warehouse deleted successfully",
     *   "data": null
     * }
     *
     * @response 404 {
     *   "success": false,
     *   "message": "Warehouse not found",
     *   "data": null
     * }
     */
    public function destroy($id)
    {
        try {
            $deleted = $this->warehouseService->deleteWarehouse($id);

            if (!$deleted) {
                return $this->errorResponse('Warehouse not found', null, 404);
            }

            return $this->successResponse('Warehouse deleted successfully');
        } catch (\Exception $e) {
            Log::error('Error deleting warehouse: ' . $e->getMessage());
            return $this->errorResponse('Error deleting warehouse', null, 400);
        }
    }

}
