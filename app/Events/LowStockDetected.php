<?php

namespace App\Events;

use App\Models\InventoryItem;
use App\Models\Stock;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LowStockDetected
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $inventoryItem;
    public $stock;
    public $warehouse;

    /**
     * Create a new event instance.
     */
    public function __construct(InventoryItem $inventoryItem, Stock $stock = null)
    {
        $this->inventoryItem = $inventoryItem;
        $this->stock = $stock;
        $this->warehouse = $stock ? $stock->warehouse : null;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
