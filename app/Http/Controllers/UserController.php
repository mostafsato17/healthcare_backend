<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    function userRegister(Request $request)
    {






        $newUser = User::create(
            [
                'username'      => $request->input("username"),
                'email'         => $request->input("email"),
                'password'      => bcrypt($request->input("password")),


                'heart_rate'    => $request->input("heart_rate") ?? 0,
                'caleories'     => $request->input("caleories") ?? 0,
                'weight'        => $request->input("weight") ?? 0,
                'blood'         => $request->input("blood") ?? 'X',
            ]
        );
        return response()->json($newUser, 200);
    }

    function userlogin(Request $request)
    {
        $user = User::where("email", $request->input("email"))->first();
        if (!$user) {
            return response()->json(["message" => "User not found"], 401);
        }
        if (!Hash::check($request->input("password"), $user->password)) {
            return response()->json(["message" => "Wrong password"], 401);
        }



        return $user;
    }


    public function getAllUser()
    {
        $users = User::all();
        return response()->json(['users' => $users]);
    }




















    public function updateData(Request $request)
    {
        $user = User::find($request->input("id"));

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        if ($request->hasFile('user_photo')) {
            $file = $request->file('user_photo');
            $originalName = $file->getClientOriginalName();
            $newName = now()->format('YmdHi') . '_' . $originalName;
            $path = $file->storeAs('uploads', $newName, 'public');
        }

        $user->update([
            'user_photo' => $path ?? $user->user_photo,

        ]);

        return response()->json(['message' => 'User updated successfully']);
    }


    public function updateName(Request $request)
    {
        $user = User::find($request->input("id"));
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        $user->update([
            'username' => $request->input('username'),
        ]);
        return response()->json(['message' => 'User updated successfully']);
    }





    public function getUserDeatils(Request $request)
    {

        $userId = $request->input('userId');
        if (!$userId) {
            return response()->json(['error' => 'userId is none'], 400);
        }
        $user = user::find($userId);
        if (!$user) {
            return response()->json(['error' => 'user not found'], 404);
        }

        return response()->json(['users' => $user]);
    }




    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(User $user) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user) {}
}
