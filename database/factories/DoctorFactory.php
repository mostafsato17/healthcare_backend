<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'doctor_name'  => 'Dr. ' . $this->faker->name,
            'specialty'    => $this->faker->randomElement(['Cardiology', 'Neurology', 'Pediatrics', 'Dermatology']),
            'location'     => $this->faker->numberBetween(100, 2000) . 'm away',
            'about'        => $this->faker->sentence(10),
            'doctor_photo' => 'uploads/default_doctor.png',
            'rating'       => $this->faker->randomFloat(1, 3.5, 5.0),
        ];
    }
}
