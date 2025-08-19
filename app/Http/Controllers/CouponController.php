<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function getAllProducts() 
    {
        $coupon = Coupon::all(); 
        return response()->json(['coupon' => $coupon]);
    }
    public function addCoupon(Request $request)
    {

        $coupon = Coupon::create(
            [
                'coupon_name'         => $request->input("name"),
                'coupon_discount'         => $request->input("discount"),
                'coupon_expire'         => $request->input("expire"),
            ]
        );
        return $coupon;
    }
}
