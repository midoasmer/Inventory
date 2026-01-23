<?php

namespace App\Http\Requests;

use App\Models\InventoryItem;
use App\Models\Warehouse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'warehouse_id' => [
                'required',
                'integer',
                Rule::exists('warehouses', 'id'),
            ],
            'inventory_item_id' => [
                'required',
                'integer',
                Rule::exists('inventory_items', 'id'),
            ],
            'quantity' => 'required|integer|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'warehouse_id.required' => 'Warehouse ID is required',
            'warehouse_id.integer' => 'Warehouse ID must be an integer',
            'warehouse_id.exists' => 'Warehouse does not exist',
            'inventory_item_id.required' => 'Inventory item ID is required',
            'inventory_item_id.integer' => 'Inventory item ID must be an integer',
            'inventory_item_id.exists' => 'Inventory item does not exist',
            'quantity.required' => 'Quantity is required',
            'quantity.integer' => 'Quantity must be an integer',
            'quantity.min' => 'Quantity must be greater than or equal to 0',
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Check if warehouse and inventory item exist
            if ($this->warehouse_id && $this->inventory_item_id) {
                $warehouse = Warehouse::find($this->warehouse_id);
                $inventoryItem = InventoryItem::find($this->inventory_item_id);

                if (!$warehouse) {
                    $validator->errors()->add('warehouse_id', 'Warehouse not found');
                }

                if (!$inventoryItem) {
                    $validator->errors()->add('inventory_item_id', 'Inventory item not found');
                }
            }
        });
    }
} 