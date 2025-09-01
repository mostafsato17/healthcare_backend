<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    function addDocotr(Request $request)
    { 
        $file = $request->file('doctor_photo');

        $originalName = $file->getClientOriginalName();

        $newName = now()->format('YmdHi') . '_' . $originalName;

        $path = $file->storeAs('uploads', $newName, 'public');
        $newDoctor = Doctor::create(
            [
                'doctor_name'   => $request->input("doctor_name"),
                'specialty'     => $request->input("specialty"),
                'location'      => $request->input("location"),
                'about'         => $request->input("about"),
                'doctor_photo'  =>  $path,
                // 'doctor_photo'  => $request->input("doctor_photo"),
                'rating'        => $request->input("rating"),
            ]
        );
        return $newDoctor;
    }

    public function getAllDoctors()
    {
        // $doctors = Doctor::all();
        $doctors = Doctor::orderBy('rating', 'desc')->get();
        return response()->json(['doctors' => $doctors]);
    }

    public function getDoctorDeatils(Request $request)
    {

        $doctorId = $request->input('doctorId');
        if (!$doctorId) {
            return response()->json(['error' => 'doctorId is none'], 400);
        }
        $doctor = Doctor::find($doctorId);
        if (!$doctor) {
            return response()->json(['error' => 'Doctor not found'], 404);
        }
        // return response()->json($doctor);
        return response()->json(['doctor' => $doctor]);
    }


    public function getTopDocotrs(Request $request) {}



    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Doctor $doctor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Doctor $doctor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Doctor $doctor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Doctor $doctor)
    {
        //
    }
}
