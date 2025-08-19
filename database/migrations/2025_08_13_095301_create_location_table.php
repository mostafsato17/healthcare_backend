<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            // $table->integer('location_userid');
            $table->foreignId('location_userid')->constrained('users')->onDelete('cascade')->onUpdate('cascade');
            $table->string('location_name', 50);
            $table->string('location_city', 50);
            $table->string('location_street', 50); 
            $table->double('location_lat');
            $table->double('location_long');
            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
