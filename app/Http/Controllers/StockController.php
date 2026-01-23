<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockRequest;
use App\Http\Requests\StockTransferRequest;
use App\Services\StockService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Stock Controller
 *
 * Handles stock management operations including adding stock and transferring between warehouses.
 *
 * @group Stock Management
 */
class StockController extends Controller
{
    use ApiResponse;

    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Add stock to warehouse
     *
     * Adds stock quantity to a specific warehouse for a given inventory item.
     *
     * @bodyParam warehouse_id integer required The warehouse ID. Example: 1
     * @bodyParam inventory_item_id integer required The inventory item ID. Example: 1
     * @bodyParam quantity integer required The quantity to add. Example: 50
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Stock added successfully",
     *   "data": null
     * }
     *
     * @response 400 {
     *   "success": false,
     *   "message": "Invalid warehouse or inventory item",
     *   "data": null
     * }
     *
     * @response 422 {
     *   "success": false,
     *   "message": "The given data was invalid.",
     *   "data": {
     *     "errors": {
     *       "warehouse_id": ["The warehouse id field is required."],
     *       "inventory_item_id": ["The inventory item id field is required."],
     *       "quantity": ["The quantity field is required."]
     *     }
     *   }
     * }
     */
    public function addStock(StockRequest $request)
    {
        try {
            $result = $this->stockService->addStock(
                $request->warehouse_id,
                $request->inventory_item_id,
                $request->quantity
            );

            if (!$result) {
                return $this->errorResponse('Invalid warehouse or inventory item', null, 400);
            }

            return $this->successResponse('Stock added successfully');
        } catch (\Exception $e) {
            Log::error('Error adding stock: ' . $e->getMessage());
            return $this->errorResponse('Error adding stock', null, 400);
        }
    }

    /**
     * Transfer stock between warehouses
     *
     * Transfers stock quantity from one warehouse to another.
     *
     * @bodyParam from_warehouse_id integer required Source warehouse ID. Example: 1
     * @bodyParam to_warehouse_id integer required Destination warehouse ID. Example: 2
     * @bodyParam inventory_item_id integer required The inventory item ID. Example: 1
     * @bodyParam quantity integer required The quantity to transfer. Example: 20
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Stock transferred successfully",
     *   "data": {
     *     "id": 1,
     *     "from_warehouse": {
     *       "id": 1,
     *       "name": "Source Warehouse"
     *     },
     *     "to_warehouse": {
     *       "id": 2,
     *       "name": "Destination Warehouse"
     *     },
     *     "inventory_item": {
     *       "id": 1,
     *       "name": "Product Name"
     *     },
     *     "quantity": 20,
     *     "status": "completed",
     *     "created_at": "2025-08-06T19:15:12.000000Z",
     *     "updated_at": "2025-08-06T19:15:12.000000Z"
     *   }
     * }
     *
     * @response 400 {
     *   "success": false,
     *   "message": "Not enough stock available.",
     *   "data": null
     * }
     *
     * @response 422 {
     *   "success": false,
     *   "message": "The given data was invalid.",
     *   "data": {
     *     "errors": {
     *       "from_warehouse_id": ["The from warehouse id field is required."],
     *       "to_warehouse_id": ["The to warehouse id field is required."],
     *       "inventory_item_id": ["The inventory item id field is required."],
     *       "quantity": ["The quantity field is required."]
     *     }
     *   }
     * }
     */
    public function transferStock(StockTransferRequest $request)
    {
        try {
            $result = $this->stockService->transferStock(
                $request->from_warehouse_id,
                $request->to_warehouse_id,
                $request->inventory_item_id,
                $request->quantity
            );

            if (!$result) {
                return $this->errorResponse('Transfer failed', null, 400);
            }

            return $this->successResponse('Stock transferred successfully');
        } catch (\Exception $e) {
            Log::error('Error transferring stock: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage(), null, 400);
        }
    }
}
