<?php

namespace App\Repositories;

use App\Models\Order;
use App\Repositories\Interfaces\OrderRepositoryInterface;

class OrderRepository implements OrderRepositoryInterface
{
    public function getUnassignedOrders()
    {
        return Order::where('assigned', false)
            ->orderBy('id')
            ->get();
    }

    public function assignOrder($order, $deliveryBoy)
    {
        $order->update([
            'assigned' => true,
            'delivery_boy_id' => $deliveryBoy->id,
            'assigned_at' => now(),
        ]);
    }
}
