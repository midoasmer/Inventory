<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InventoryItemRequest extends FormRequest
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
        $rules = [
            'name' => 'required|string|max:255',
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('inventory_items')->ignore($this->route('inventory_item')),
            ],
            'price' => 'required|numeric|min:0',
        ];

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Item name is required',
            'name.string' => 'Item name must be a string',
            'name.max' => 'Item name cannot exceed 255 characters',
            'sku.required' => 'SKU is required',
            'sku.string' => 'SKU must be a string',
            'sku.max' => 'SKU cannot exceed 50 characters',
            'sku.unique' => 'SKU must be unique',
            'price.required' => 'Price is required',
            'price.numeric' => 'Price must be a number',
            'price.min' => 'Price must be greater than or equal to 0',
        ];
    }
} 