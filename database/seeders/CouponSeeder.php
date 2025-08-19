<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('coupon')->insert([
            [
                'coupon_name'    => 'DISCOUNT10',
                'coupon_discount'=> 10,
                'coupon_expire'  => now()->addDays(10),
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'coupon_name'    => 'SALE20',
                'coupon_discount'=> 20,
                'coupon_expire'  => now()->addMonth(),
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}
