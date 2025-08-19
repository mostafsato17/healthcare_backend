<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = [1, 2, 3, 8, 10, 24, 25];

        foreach ($userIds as $id) {
            DB::table('locations')->insert([
                'location_userid' => $id,
                'location_name'   => 'Home ' . $id,
                'location_city'   => 'City ' . $id,
                'location_street' => 'Street ' . rand(1, 50),
                'location_lat'    => fake()->latitude(),
                'location_long'   => fake()->longitude(),
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }
    }
}
