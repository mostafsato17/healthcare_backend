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



            $table->unsignedBigInteger('product_id')
                ->after('article_id')
                ->nullable();

            $table->tinyInteger('articales_or_product')
                ->after('product_id')
                ->comment('1 -> articales || 0 -> products');

            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('favorites', function (Blueprint $table) {

            $table->dropForeign(['product_id']);


            $table->dropColumn(['product_id', 'articales_or_product']);
        });
    }
};
