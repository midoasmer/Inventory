<?php

namespace App\Listeners;

use App\Events\LowStockDetected;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendLowStockNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(LowStockDetected $event): void
    {
        $item = $event->inventoryItem;
        $stock = $event->stock;
        $warehouse = $event->warehouse;

        // Log detailed low stock notification
        $logData = [
            'item_id' => $item->id,
            'item_name' => $item->name,
            'sku' => $item->sku,
            'total_stock' => $item->total_stock,
            'timestamp' => now(),
        ];

        if ($stock && $warehouse) {
            $logData['warehouse_id'] = $warehouse->id;
            $logData['warehouse_name'] = $warehouse->name;
            $logData['warehouse_location'] = $warehouse->location;
            $logData['stock_quantity'] = $stock->quantity;
            $logData['stock_id'] = $stock->id;
        }

        Log::info('Low stock detected', $logData);


        // Here you would typically send an email notification to admin
    }
}
