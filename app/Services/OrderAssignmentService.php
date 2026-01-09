<?php

namespace App\Services;

use App\Models\DeliveryBoy;
use App\Repositories\Interfaces\OrderRepositoryInterface;

class OrderAssignmentService
{
    public function __construct(
        protected OrderRepositoryInterface $orderRepo
    ) {}

    public function assignOrders(): void
    {
        $deliveryBoys = DeliveryBoy::all();
        $orders = $this->orderRepo->getUnassignedOrders();

        foreach ($orders as $order) {
            foreach ($deliveryBoys as $boy) {

                $currentCount = $boy->orders()
                    ->where('assigned_at', '>=', now()->subMinutes($boy->delivery_duration))
                    ->count();

                if ($currentCount < $boy->max_quantity) {
                    $this->orderRepo->assignOrder($order, $boy);
                    break;
                }
            }
        }
    }
}
