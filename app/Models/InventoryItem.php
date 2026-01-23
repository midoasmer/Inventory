<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class InventoryItem extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'stocks', 'inventory_item_id', 'warehouse_id')
            ->withPivot('quantity');
    }

    /**
     * Search scope for inventory items
     */
    public function scopeSearch(Builder $query, string $search = null, array $priceRange = null): Builder
    {
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($priceRange) {
            $minPrice = $priceRange['min'] ?? 0;
            $maxPrice = $priceRange['max'] ?? PHP_FLOAT_MAX;
            
            $query->whereBetween('price', [$minPrice, $maxPrice]);
        }

        return $query;
    }

    /**
     * Get total stock quantity across all warehouses
     */
    public function getTotalStockAttribute(): int
    {
        return $this->stocks()->sum('quantity');
    }

    /**
     * Check if item is low in stock (less than 10 items)
     */
    public function isLowStock(): bool
    {
        return $this->total_stock < 10;
    }
}
