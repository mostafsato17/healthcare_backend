<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        $this->call([
            OrdersTableSeeder::class,
            LocationSeeder::class
        ]);
        // \App\Models\User::factory(3)->create();
        // \App\Models\Doctor::factory(3)->create();
        // \App\Models\Article::factory(3)->create();
    }
}
