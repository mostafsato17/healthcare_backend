<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DoctorSchedule;

class DoctorScheduleSeeder extends Seeder
{
    public function run()
    {
        $schedules = [

            ['doctor_id' => 4, 'day_of_week' => 1, 'start_time' => '09:00:00', 'end_time' => '17:00:00'],
            ['doctor_id' => 4, 'day_of_week' => 2, 'start_time' => '09:00:00', 'end_time' => '17:00:00'],
            ['doctor_id' => 4, 'day_of_week' => 3, 'start_time' => '09:00:00', 'end_time' => '17:00:00'],
            ['doctor_id' => 4, 'day_of_week' => 4, 'start_time' => '09:00:00', 'end_time' => '17:00:00'],
            ['doctor_id' => 4, 'day_of_week' => 5, 'start_time' => '09:00:00', 'end_time' => '17:00:00'],


            ['doctor_id' => 5, 'day_of_week' => 6, 'start_time' => '10:00:00', 'end_time' => '14:00:00'],
            ['doctor_id' => 5, 'day_of_week' => 7, 'start_time' => '10:00:00', 'end_time' => '14:00:00'],
        ];

        foreach ($schedules as $schedule) {
            DoctorSchedule::create($schedule);
        }
    }
}
