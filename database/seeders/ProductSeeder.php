<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'product_name'       => 'Milk Bottle',
                'product_photo'      => 'milk.jpg',
                'product_desc'       => 'Fresh milk 1L',
                'product_quantity'   => 50,
                'product_price'      => 2.50,
                'product_rating'     => 4.5,
                'product_ml_or_pcs'  => true,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'product_name'       => 'Chocolate Bar',
                'product_photo'      => 'chocolate.jpg',
                'product_desc'       => 'Dark chocolate 100g',
                'product_quantity'   => 200,
                'product_price'      => 1.20,
                'product_rating'     => 4.0,
                'product_ml_or_pcs'  => false,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
        ]);
    }
}
