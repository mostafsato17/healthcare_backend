<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
    public function addLocation(Request $request)
    {
        $newLocation = Location::create(
            [
                'location_userid'   => $request->input("userid"),
                'location_name'     => $request->input("name"),
                'location_city'     => $request->input("city"),
                'location_street'   => $request->input("street"),
                'location_lat'      => $request->input("lat"),
                'location_long'     => $request->input("long"),
            ]
        );
        return $newLocation;
    }
}