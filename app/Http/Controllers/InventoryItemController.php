<?php

namespace App\Http\Controllers;

use App\Http\Requests\InventoryItemRequest;
use App\Http\Resources\InventoryItemResource;
use App\Repositories\InventoryItemRepository;
use App\Services\InventoryItemService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Inventory Item Controller
 *
 * Handles all inventory item operations including CRUD, search, and warehouse-specific inventory.
 *
 * @group Inventory Items
 */
class InventoryItemController extends Controller
{
    use ApiResponse;

    protected $inventoryItemService;

    public function __construct(InventoryItemService $inventoryItemService)
    {
        $this->inventoryItemService = $inventoryItemService;
    }

    /**
     * Get all inventory items
     *
     * Retrieves a paginated list of all inventory items with optional filtering.
     *
     * @queryParam per_page integer Number of items per page. Example: 10
     * @queryParam page integer Page number. Example: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Inventory items retrieved successfully",
     *   "data": {
     *     "items": [
     *       {
     *         "id": 1,
     *         "name": "Samsung Galaxy S23 Phone",
     *         "sku": "PHN-SAMS-S23",
     *         "price": 15000.00,
     *         "total_stock": 50,
     *         "is_low_stock": false,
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
                'min_price' => 'nullable|numeric|min:0',
                'max_price' => 'nullable|numeric|min:0',
                'per_page' => 'integer|min:1|max:100',
            ]);

            $perPage = $request->get('per_page', 10);
            $filters = [
                'search' => $request->get('search'),
                'min_price' => $request->get('min_price'),
                'max_price' => $request->get('max_price'),
            ];

            $items = $this->inventoryItemService->listItems($filters, $perPage);

            return $this->successResponse(
                'Inventory items retrieved successfully',
                InventoryItemResource::paginate($items)
            );
        } catch (\Exception $e) {
            Log::error('Error retrieving inventory items: ' . $e->getMessage());
            return $this->errorResponse('Error retrieving inventory items', null, 400);
        }
    }

    /**
     * Get inventory item by ID
     *
     * Retrieves a specific inventory item by its ID with stock information.
     *
     * @urlParam id integer required The inventory item ID. Example: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Inventory item retrieved successfully",
     *   "data": {
     *     "id": 1,
     *     "name": "Samsung Galaxy S23 Phone",
     *     "sku": "PHN-SAMS-S23",
     *     "price": 15000.00,
     *     "total_stock": 50,
     *     "is_low_stock": false,
     *     "stocks": [
     *       {
     *         "id": 1,
     *         "warehouse_id": 1,
     *         "inventory_item_id": 1,
     *         "quantity": 30,
     *         "warehouse": {
     *           "id": 1,
     *           "name": "Main Warehouse Cairo",
     *           "location": "New Cairo, Industrial Zone"
     *         },
     *         "created_at": "2025-08-06T19:15:12.000000Z",
     *         "updated_at": "2025-08-06T19:15:12.000000Z"
     *       }
     *     ],
     *     "created_at": "2025-08-06T19:15:12.000000Z",
     *     "updated_at": "2025-08-06T19:15:12.000000Z"
     *   }
     * }
     *
     * @response 404 {
     *   "success": false,
     *   "message": "Inventory item not found",
     *   "data": null
     * }
     */
    public function show($id)
    {
        try {
            $item = $this->inventoryItemService->getItem($id);

            if (!$item) {
                return $this->errorResponse('Inventory item not found', null, 404);
            }

            return $this->successResponse(
                'Inventory item retrieved successfully',
                InventoryItemResource::item($item)
            );
        } catch (\Exception $e) {
            Log::error('Error retrieving inventory item: ' . $e->getMessage());
            return $this->errorResponse('Error retrieving inventory item', null, 400);
        }
    }

    /**
     * Create new inventory item
     *
     * Creates a new inventory item with the provided data.
     *
     * @bodyParam name string required The item name. Example: New Product
     * @bodyParam sku string required The item SKU. Example: PROD-001
     * @bodyParam price numeric required The item price. Example: 100.00
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Inventory item created successfully",
     *   "data": {
     *     "id": 2,
     *     "name": "New Product",
     *     "sku": "PROD-001",
     *     "price": 100.00,
     *     "total_stock": 0,
     *     "is_low_stock": true,
     *     "created_at": "2025-08-06T19:15:12.000000Z",
     *     "updated_at": "2025-08-06T19:15:12.000000Z"
     *   }
     * }
     *
     * @response 422 {
     *   "success": false,
     *   "message": "The given data was invalid.",
     *   "data": {
     *     "errors": {
     *       "name": ["The name field is required."],
     *       "sku": ["The sku field is required."],
     *       "price": ["The price field is required."]
     *     }
     *   }
     * }
     */
    public function store(InventoryItemRequest $request)
    {
        try {
            $item = $this->inventoryItemService->createItem($request->validated());

            return $this->successResponse(
                'Inventory item created successfully',
                InventoryItemResource::item($item),
                201
            );
        } catch (\Exception $e) {
            Log::error('Error creating inventory item: ' . $e->getMessage());
            return $this->errorResponse('Error creating inventory item', null, 400);
        }
    }

    /**
     * Update inventory item
     *
     * Updates an existing inventory item with the provided data.
     *
     * @urlParam id integer required The inventory item ID. Example: 1
     * @bodyParam name string The item name. Example: Updated Product Name
     * @bodyParam sku string The item SKU. Example: PROD-001-UPDATED
     * @bodyParam price numeric The item price. Example: 150.00
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Inventory item updated successfully",
     *   "data": {
     *     "id": 2,
     *     "name": "Updated Product Name",
     *     "sku": "PROD-001-UPDATED",
     *     "price": 150.00,
     *     "total_stock": 0,
     *     "is_low_stock": true,
     *     "created_at": "2025-08-06T19:15:12.000000Z",
     *     "updated_at": "2025-08-06T19:15:12.000000Z"
     *   }
     * }
     *
     * @response 404 {
     *   "success": false,
     *   "message": "Inventory item not found",
     *   "data": null
     * }
     */
    public function update(InventoryItemRequest $request, $id)
    {
        try {
            $item = $this->inventoryItemService->updateItem($id, $request->validated());

            if (!$item) {
                return $this->errorResponse('Inventory item not found', null, 404);
            }

            return $this->successResponse(
                'Inventory item updated successfully',
                InventoryItemResource::item($item)
            );
        } catch (\Exception $e) {
            Log::error('Error updating inventory item: ' . $e->getMessage());
            return $this->errorResponse('Error updating inventory item', null, 400);
        }
    }

    /**
     * Delete inventory item
     *
     * Deletes an inventory item by its ID.
     *
     * @urlParam id integer required The inventory item ID. Example: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Inventory item deleted successfully",
     *   "data": null
     * }
     *
     * @response 404 {
     *   "success": false,
     *   "message": "Inventory item not found",
     *   "data": null
     * }
     */
    public function destroy($id)
    {
        try {
            $deleted = $this->inventoryItemService->deleteItem($id);

            if (!$deleted) {
                return $this->errorResponse('Inventory item not found', null, 404);
            }

            return $this->successResponse('Inventory item deleted successfully');
        } catch (\Exception $e) {
            Log::error('Error deleting inventory item: ' . $e->getMessage());
            return $this->errorResponse('Error deleting inventory item', null, 400);
        }
    }


    /**
     * Get warehouse inventory
     *
     * Retrieves inventory items for a specific warehouse with stock information.
     *
     * @urlParam warehouse_id integer required The warehouse ID. Example: 1
     * @queryParam per_page integer Number of items per page. Example: 10
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Warehouse inventory retrieved successfully",
     *   "data": {
     *     "items": [
     *       {
     *         "id": 1,
     *         "name": "Product Name",
     *         "sku": "PROD-001",
     *         "price": 100.00,
     *         "total_stock": 30,
     *         "is_low_stock": false,
     *         "stocks": [
     *           {
     *             "id": 1,
     *             "warehouse_id": 1,
     *             "inventory_item_id": 1,
     *             "quantity": 30
     *           }
     *         ]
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
     *
     * @response 404 {
     *   "success": false,
     *   "message": "Warehouse not found",
     *   "data": null
     * }
     */
    public function warehouseInventory($warehouseId, Request $request)
    {
        $request->validate([
            'search' => 'nullable|string',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'low_stock_only' => 'nullable|boolean',
            'per_page' => 'integer|min:1|max:100',
        ]);
        try {


            $filters = [
                'warehouse_id' => (int) $warehouseId,
                'search' => $request->get('search'),
                'min_price' => $request->get('min_price'),
                'max_price' => $request->get('max_price'),
                'low_stock_only' => $request->boolean('low_stock_only'),
            ];

            $perPage = $request->get('per_page', 10);
            $items = $this->inventoryItemService->getWarehouseInventory((int) $warehouseId, $perPage, $filters);

            if ($items === null) {
                return $this->errorResponse('Warehouse not found', null, 404);
            }

            return $this->successResponse(
                'Warehouse inventory retrieved successfully',
                InventoryItemResource::paginate($items)
            );
        } catch (\Exception $e) {
            Log::error('Error retrieving warehouse inventory: ' . $e->getMessage());
            return $this->errorResponse('Error retrieving warehouse inventory', null, 400);
        }
    }
}
