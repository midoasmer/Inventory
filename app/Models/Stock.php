<?php

namespace App\Models;

use App\Events\LowStockDetected;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function booted()
    {
        static::updated(function ($stock) {
            // Check if stock quantity is low after update
            if ($stock->quantity < 10) {
                event(new LowStockDetected($stock->inventoryItem, $stock));
            }
        });

        static::created(function ($stock) {
            // Check if stock quantity is low after creation
            if ($stock->quantity < 10) {
                event(new LowStockDetected($stock->inventoryItem, $stock));
            }
        });
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }
}
