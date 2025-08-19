<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrdersController extends Controller
{
    public function getAllOrders()
    {
        try {
            $orders = Order::with(['users', 'location'])->get();
            return response()->json([
                'success' => true,
                'orders' => $orders
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve orders',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function addOrder(Request $request)
    {
        $newOrder = Order::create(
            [
                'orders_userid'         => $request->input("userid"),
                'orders_location'       => $request->input("location"),
                'orders_delivery_type'  => $request->input("delivery_type"),
                'orders_price'          => $request->input("price"),
                'orders_delivery_price' => $request->input("delivery_price"),
                'orders_coupon'         => $request->input("coupon"),
                'orders_pricetotal'     => $request->input("pricetotal"),
                'orders_date'           => $request->input("date"),
                'orders_status'         => $request->input("status"),
                'orders_delivery'       => $request->input("delivery"),
            ]
        );
        return $newOrder;
    }
}
