<?php

namespace App\Http\Requests;

use App\Models\Stock;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'from_warehouse_id' => [
                'required',
                'integer',
                Rule::exists('warehouses', 'id'),
                'different:to_warehouse_id',
            ],
            'to_warehouse_id' => [
                'required',
                'integer',
                Rule::exists('warehouses', 'id'),
            ],
            'inventory_item_id' => [
                'required',
                'integer',
                Rule::exists('inventory_items', 'id'),
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'from_warehouse_id.required' => 'Source warehouse ID is required',
            'from_warehouse_id.integer' => 'Source warehouse ID must be an integer',
            'from_warehouse_id.exists' => 'Source warehouse does not exist',
            'from_warehouse_id.different' => 'Source and destination warehouses must be different',

            'to_warehouse_id.required' => 'Destination warehouse ID is required',
            'to_warehouse_id.integer' => 'Destination warehouse ID must be an integer',
            'to_warehouse_id.exists' => 'Destination warehouse does not exist',

            'inventory_item_id.required' => 'Inventory item ID is required',
            'inventory_item_id.integer' => 'Inventory item ID must be an integer',
            'inventory_item_id.exists' => 'Inventory item does not exist',

            'quantity.required' => 'Quantity is required',
            'quantity.integer' => 'Quantity must be an integer',
            'quantity.min' => 'Quantity must be at least 1',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $fromWarehouseId = (int) $this->input('from_warehouse_id');
            $inventoryItemId = (int) $this->input('inventory_item_id');
            $requestedQty = (int) $this->input('quantity');

            $availableQty = (int) (Stock::query()
                ->where('warehouse_id', $fromWarehouseId)
                ->where('inventory_item_id', $inventoryItemId)
                ->value('quantity') ?? 0);

            if ($availableQty < $requestedQty) {
                $validator->errors()->add(
                    'quantity',
                    "Insufficient stock in source warehouse. Available: {$availableQty}, Requested: {$requestedQty}"
                );
            }
        });
    }
}

