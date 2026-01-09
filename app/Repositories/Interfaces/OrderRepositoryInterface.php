<?php

namespace App\Repositories\Interfaces;

interface OrderRepositoryInterface
{
    public function getUnassignedOrders();
    public function assignOrder($order, $deliveryBoy);
}