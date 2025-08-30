<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. 
     */
    public function up(): void
    {
        Schema::table('favorites', function (Blueprint $table) {

            $table->integer('articale_id')->default(null)->constrained()->onDelete('cascade');
            $table->integer('product_id')->default(null)->constrained()->onDelete('cascade');
            $table->boolean('articale_or_product')->nullable()->comment("1 -> articale || 2 -> product");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
