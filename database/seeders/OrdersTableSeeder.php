<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrdersTableSeeder extends Seeder
{
    public function run()
    {
        $users = [1, 2, 3, 8, 10, 24, 25];

        foreach ($users as $userId) {
            // Get location for this user
            $location = DB::table('locations')
                ->where('location_userid', $userId)
                ->first();

            if ($location) {
                $price          = rand(100, 500);
                $deliveryPrice  = rand(10, 50);
                $coupon         = rand(0, 20); // percentage discount

                // Avoid division by zero
                if ($price > 0) {
                    $priceTotal = $price + $deliveryPrice - (($price * $coupon) / 100);
                } else {
                    $priceTotal = $price + $deliveryPrice;
                }

                DB::table('orders')->insert([
                    'orders_userid'        => $userId, 
                    'orders_location'      => $location->id,
                    'orders_delivery_type' => rand(0, 1),
                    'orders_price'         => $price,
                    'orders_delivery_price' => $deliveryPrice,
                    'orders_coupon'        => $coupon,
                    'orders_pricetotal'    => $priceTotal,
                    'orders_date'          => Carbon::now()->toDateString(),
                    'orders_status'        => 'pending',
                    'orders_delivery'      => rand(0, 1) ? rand(1, 5) : null,
                    'created_at'           => Carbon::now(),
                    'updated_at'           => Carbon::now(),
                ]);
            }
        }
    }
}
