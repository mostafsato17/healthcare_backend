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
    public function findCoupon(Request $request)
    {
        $coupon = $request->input('coupon');

        if (!$coupon || strlen($coupon) < 3) {
            return response()->json([
                'status'   => 'error',
                'message'  => 'Code is too short.',
                'received' => $coupon,
            ], 400);
        }

        $code = \App\Models\Coupon::where('coupon_name', $coupon)->first();

        if ($code) {
            return response()->json([
                'status' => 'success',
                'coupon' => $code,
            ]);
        } else {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid coupon code.',
            ], 404);
        }
    }
}
