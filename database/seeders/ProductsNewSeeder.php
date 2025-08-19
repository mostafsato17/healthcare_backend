<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsNewSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                "product_name" => "Paracetamol 500mg",
                "product_photo" => "https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=500&h=500&fit=crop&auto=format&fm=png",
                "product_desc" => "Pain relief and fever reducer. Take 1-2 tablets every 4-6 hours as needed. Box contains 20 tablets.",
                "product_quantity" => 150,
                "product_price" => 12.99,
                "product_newprice" => 12.99,
                "product_rating" => 4.7,
                "product_ml_or_pcs" => 1
            ],
            [
                "product_name" => "Ibuprofen 400mg",
                "product_photo" => "https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=500&h=500&fit=crop&auto=format&fm=png",
                "product_desc" => "Anti-inflammatory pain reliever. Take 1 tablet every 8 hours with food. Box contains 30 tablets.",
                "product_quantity" => 120,
                "product_price" => 15.99,
                "product_newprice" => 13.99,
                "product_rating" => 4.5,
                "product_ml_or_pcs" => 1
            ],
            [
                "product_name" => "Cough Syrup",
                "product_photo" => "https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=500&h=500&fit=crop&auto=format&fm=png",
                "product_desc" => "Effective cough suppressant for dry cough. Take 10ml every 6 hours. Bottle contains 200ml.",
                "product_quantity" => 80,
                "product_price" => 18.50,
                "product_newprice" => 16.50,
                "product_rating" => 4.3,
                "product_ml_or_pcs" => 0
            ],
            [
                "product_name" => "Vitamin D3 1000 IU",
                "product_photo" => "https://images.unsplash.com/photo-1550572017-edd951b55104?w=500&h=500&fit=crop&auto=format&fm=png",
                "product_desc" => "Essential vitamin for bone health and immune system. Take 1 capsule daily. Box contains 60 capsules.",
                "product_quantity" => 200,
                "product_price" => 24.99,
                "product_newprice" => 24.99,
                "product_rating" => 4.8,
                "product_ml_or_pcs" => 1
            ],
            [
                "product_name" => "Antibacterial Hand Sanitizer",
                "product_photo" => "https://images.unsplash.com/photo-1584744982491-665216d95f8b?w=500&h=500&fit=crop&auto=format&fm=png",
                "product_desc" => "70% alcohol hand sanitizer kills 99.9% of germs. Apply small amount and rub hands together. Bottle contains 250ml.",
                "product_quantity" => 300,
                "product_price" => 8.99,
                "product_newprice" => 6.99,
                "product_rating" => 4.6,
                "product_ml_or_pcs" => 0
            ],
            [
                "product_name" => "Omeprazole 20mg",
                "product_photo" => "https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=500&h=500&fit=crop&auto=format&fm=png",
                "product_desc" => "Proton pump inhibitor for acid reflux and heartburn. Take 1 capsule before breakfast. Box contains 14 capsules.",
                "product_quantity" => 90,
                "product_price" => 22.50,
                "product_newprice" => 19.99,
                "product_rating" => 4.4,
                "product_ml_or_pcs" => 1
            ],
            [
                "product_name" => "Multivitamin Syrup",
                "product_photo" => "https://images.unsplash.com/photo-1559181567-c3190ca9959b?w=500&h=500&fit=crop&auto=format&fm=png",
                "product_desc" => "Complete multivitamin supplement for children and adults. Take 5ml daily after meals. Bottle contains 150ml.",
                "product_quantity" => 60,
                "product_price" => 16.75,
                "product_newprice" => 16.75,
                "product_rating" => 4.2,
                "product_ml_or_pcs" => 0
            ],
            [
                "product_name" => "Aspirin 325mg",
                "product_photo" => "https://images.unsplash.com/photo-1550572017-edd951b55104?w=500&h=500&fit=crop&auto=format&fm=png",
                "product_desc" => "Pain reliever and blood thinner. Take 1 tablet daily as directed by physician. Box contains 100 tablets.",
                "product_quantity" => 180,
                "product_price" => 9.99,
                "product_newprice" => 7.99,
                "product_rating" => 4.5,
                "product_ml_or_pcs" => 1
            ],
            [
                "product_name" => "Antihistamine Loratadine 10mg",
                "product_photo" => "https://images.unsplash.com/photo-1628771065518-0d82f1938462?w=500&h=500&fit=crop&auto=format&fm=png",
                "product_desc" => "24-hour allergy relief for hay fever and allergic reactions. Take 1 tablet daily. Box contains 30 tablets.",
                "product_quantity" => 100,
                "product_price" => 14.50,
                "product_newprice" => 12.50,
                "product_rating" => 4.6,
                "product_ml_or_pcs" => 1
            ],
            [
                "product_name" => "Nasal Decongestant Spray",
                "product_photo" => "https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=500&h=500&fit=crop&auto=format&fm=png",
                "product_desc" => "Fast-acting nasal spray for congestion relief. Use 1-2 sprays per nostril every 12 hours. Bottle contains 15ml.",
                "product_quantity" => 75,
                "product_price" => 11.25,
                "product_newprice" => 11.25,
                "product_rating" => 4.1,
                "product_ml_or_pcs" => 0
            ],
            [
                "product_name" => "Calcium + Vitamin D Tablets",
                "product_photo" => "https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=500&h=500&fit=crop&auto=format&fm=png",
                "product_desc" => "Essential for bone health and muscle function. Take 2 tablets daily with meals. Box contains 60 tablets.",
                "product_quantity" => 140,
                "product_price" => 19.99,
                "product_newprice" => 17.99,
                "product_rating" => 4.7,
                "product_ml_or_pcs" => 1
            ],
            [
                "product_name" => "Antacid Liquid",
                "product_photo" => "https://images.unsplash.com/photo-1559181567-c3190ca9959b?w=500&h=500&fit=crop&auto=format&fm=png",
                "product_desc" => "Fast relief from heartburn and indigestion. Take 10-20ml after meals and at bedtime. Bottle contains 300ml.",
                "product_quantity" => 55,
                "product_price" => 13.75,
                "product_newprice" => 13.75,
                "product_rating" => 4.3,
                "product_ml_or_pcs" => 0
            ]
        ]);
    }
}
