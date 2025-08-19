<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model 
{
    use HasFactory;

    protected $fillable = [
        'location_userid',
        'location_name',
        'location_city',
        'location_street',
        'location_lat',
        'location_long',
    ];
    public function users()
    {
        return $this->hasMany(User::class, 'user_id');
    }
    public function orders()
    {
        return $this->hasMany(Order::class, 'orders_location');
    }
}
