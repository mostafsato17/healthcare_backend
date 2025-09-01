<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_name',
        'specialty',
        'location',
        'about', 
        'doctor_photo',
        'rating',
    ];
    public function appointments()
{
    return $this->hasMany(Appointment::class, 'doctor_id', 'id');
}

}
