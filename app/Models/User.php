<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
        'username',
        'email',
        'password',
        'user_photo',
        "heart_rate",
        "caleories",
        "weight",
        "blood",

    ];

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }


    protected $casts = ['password'];
    protected $hidden = [
        "password",
    ];
    public function favoriteArticles()
    {
        return $this->belongsToMany(Article::class, 'favorites');
    }
    public function location()
    {
        return $this->belongsToMany(Location::class, 'location_userid');
    }
    public function Orders()
    {
        return $this->hasMany(Order::class);
    }
    public function cart()
    {
        return $this->hasMany(Cart::class);
    }
}
