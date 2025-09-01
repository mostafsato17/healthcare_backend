<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoctorSchedule;
use App\Models\Appointment;
use Carbon\Carbon;

class AppointmentController extends Controller
{

    public function getDays(Request $request)
    {
        $doctorId = $request->input('doctor_id');

        $days = DoctorSchedule::where('doctor_id', $doctorId)
            ->pluck('day_of_week');

        return response()->json($days);
    }


    public function getTimes(Request $request)
    {
        $doctorId = $request->input('doctor_id');
        $date     = $request->input('date');

        $dayOfWeek = Carbon::parse($date)->dayOfWeekIso;

        $schedule = DoctorSchedule::where('doctor_id', $doctorId)
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if (!$schedule) {
            return response()->json(['times' => []]);
        }

        $booked = Appointment::where('doctor_id', $doctorId)
            ->where('appointment_date', $date)
            ->pluck('appointment_time')
            ->toArray();

        $start = Carbon::parse($schedule->start_time);
        $end   = Carbon::parse($schedule->end_time);
        $times = [];

        while ($start < $end) {
            $timeStr = $start->format('H:i:s');
            $times[] = [
                'time'   => $timeStr,
                'locked' => in_array($timeStr, $booked)
            ];
            $start->addHour();
        }

        return response()->json($times);
    }


    public function book(Request $request)
    {
        $userId   = $request->input('user_id');
        $doctorId = $request->input('doctor_id');
        $date     = $request->input('date');
        $time     = $request->input('time');

        $exists = Appointment::where('doctor_id', $doctorId)
            ->where('appointment_date', $date)
            ->where('appointment_time', $time)
            ->exists();

        if ($exists) {
            return response()->json(['error' => 'Time slot already booked'], 422);
        }

        $appointment = Appointment::create([
            'user_id'          => $userId,
            'doctor_id'        => $doctorId,
            'appointment_date' => $date,
            'appointment_time' => $time,
            'status'           => 'pending'
        ]);

        return response()->json([
            'message' => 'Booked successfully',
            'appointment' => $appointment
        ]);
    }


    public function getDoctorAppointments(Request $request)
    {
        $doctorAppointments = Appointment::where('doctor_id', $request->input('doctor_id'))
            ->select('appointment_date', 'appointment_time')
            ->get();
        return response()->json([
            'message' => 'Shows successfully',
            'appointment' => $doctorAppointments
        ]);
    }

    public function getNotification(Request $request)
    {
        $today = Carbon::today();

        $notification = Appointment::where('user_id', $request->input('user_id'))
            ->whereDate('appointment_date', '>=', $today)
            ->with('doctor:id,doctor_name')
            ->orderBy('appointment_date', 'asc')
            ->get(['doctor_id', 'appointment_date', 'appointment_time']);

        $data = $notification->map(function ($item) {
            return [
                'doctor_name'      => $item->doctor->doctor_name ?? null,
                'appointment_date' => $item->appointment_date,
                'appointment_time' => $item->appointment_time,
            ];
        });

        return response()->json([
            'message'      => 'Shows successfully',
            'notification' => $data
        ]);
    }
}
