<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {  
            $table->id();
            $table->unsignedBigInteger('orders_userid');
            $table->unsignedBigInteger('orders_location');
            $table->boolean('orders_delivery_type')->nullable()->default(0)->comment('1 -> delivery || 0 -> pick up'); 
            $table->decimal('orders_price', 10, 2)->default(0);
            $table->decimal('orders_delivery_price', 10, 2)->default(0);
            $table->boolean('orders_coupon')->nullable()->default(0)->comment('1 -> coupon || 0 -> no coupon');
            $table->decimal('orders_pricetotal', 10, 2)->default(0);
            $table->date('orders_date')->nullable();
            $table->string('orders_status')->default('pending');
            $table->integer('orders_delivery')->nullable();

            $table->timestamps();

            // Add foreign key constraints after creating the columns
            $table->foreign('orders_userid')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('orders_location')->references('id')->on('locations')->onDelete('cascade')->onUpdate('cascade');
        });
    } 

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
