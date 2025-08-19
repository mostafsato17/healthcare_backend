<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'username'    => $this->faker->userName,
            'email'       => $this->faker->unique()->safeEmail,
            'password'    => Hash::make('password123'),
            'user_photo'  => 'uploads/default_user.png',
            'heart_rate'  => $this->faker->numberBetween(60, 100),
            'caleories'   => $this->faker->numberBetween(1800, 3000),
            'weight'      => $this->faker->numberBetween(50, 100),
            'blood'       => $this->faker->randomElement(['O+', 'A+', 'B-', 'AB+']),
        ];
    }
}