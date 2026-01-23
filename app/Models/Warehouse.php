<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $guarded = [];


    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }


    public function inventoryItems()
    {
        return $this->hasManyThrough(InventoryItem::class, Stock::class, 'warehouse_id', 'id', 'id', 'inventory_item_id');
    }


    public function outgoingTransfers()
    {
        return $this->hasMany(StockTransfer::class, 'from_warehouse_id');
    }

    public function incomingTransfers()
    {
        return $this->hasMany(StockTransfer::class, 'to_warehouse_id');
    }

    /**
     * Get total inventory count for this warehouse
     */
    public function getTotalInventoryCountAttribute(): int
    {
        return $this->stocks()->sum('quantity');
    }

}
