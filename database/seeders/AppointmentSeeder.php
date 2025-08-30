<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;

class AppointmentSeeder extends Seeder
{
    public function run()
    {
        $appointments = [

            ['user_id' => 1, 'doctor_id' => 4, 'appointment_date' => '2025-09-03', 'appointment_time' => '10:00:00', 'status' => 'confirmed'],


            ['user_id' => 2, 'doctor_id' => 4, 'appointment_date' => '2025-09-03', 'appointment_time' => '14:00:00', 'status' => 'confirmed'],


            ['user_id' => 3, 'doctor_id' => 5, 'appointment_date' => '2025-09-06', 'appointment_time' => '11:00:00', 'status' => 'pending'],


            ['user_id' => 8, 'doctor_id' => 6, 'appointment_date' => '2025-09-07', 'appointment_time' => '09:30:00', 'status' => 'confirmed'],


            ['user_id' => 10, 'doctor_id' => 7, 'appointment_date' => '2025-09-08', 'appointment_time' => '13:00:00', 'status' => 'pending'],


            ['user_id' => 24, 'doctor_id' => 8, 'appointment_date' => '2025-09-09', 'appointment_time' => '15:00:00', 'status' => 'confirmed'],
        ];

        foreach ($appointments as $appointment) {
            Appointment::create($appointment);
        }
    }
}
