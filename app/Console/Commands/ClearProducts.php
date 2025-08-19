<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;

class ClearProducts extends Command
{
    protected $signature = 'products:clear';
    protected $description = 'Remove all products from database';

    public function handle()
    {
        $count = Product::count();
        
        if ($this->confirm("Are you sure you want to delete all {$count} products?")) {
            Product::truncate();
            $this->info('All products have been removed successfully!');
        }
    }
}