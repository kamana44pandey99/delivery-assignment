<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DeliveryBoy;

class DeliveryBoySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DeliveryBoy::insert([
            ['name' => 'A', 'max_quantity' => 2, 'delivery_duration' => 30],
            ['name' => 'B', 'max_quantity' => 4, 'delivery_duration' => 30],
            ['name' => 'C', 'max_quantity' => 5, 'delivery_duration' => 30],
            ['name' => 'D', 'max_quantity' => 3, 'delivery_duration' => 30],
        ]);
    }
}
