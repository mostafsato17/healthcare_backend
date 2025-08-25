<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
 
    protected $table = 'orders'; 

    protected $fillable = [
        'orders_userid',
        'orders_location',
        'orders_delivery_type',
        'orders_price',
        'orders_delivery_price',
        'orders_coupon',
        'orders_pricetotal',
        'orders_date',
        'orders_status',
        'orders_delivery',
    ];

    protected $casts = [
        'orders_date' => 'datetime',
    ];
    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function location()
    {
        return $this->belongsTo(Location::class, 'location_userid');
    }
}
