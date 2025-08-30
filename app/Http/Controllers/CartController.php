<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Favorite;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Exists;

class CartController extends Controller
{
    public function addProduct(Request $request)
    {
        $product = Cart::where('user_id', $request->input("user_id"))->where('product_id', $request->input("product_id"))->first();
        if ($product) {
            $product->increment('quantity');
        } else {
            $product = Cart::create([
                'user_id' => $request->input('user_id'),
                'product_id' => $request->input('product_id'),
                'quantity' => 1,

            ]);
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Product add to the cart success',
            "product" => $product
        ]);
    }


    public function checkoutCart(Request $request)
    {

        $userId = $request->input("user_id");
        Cart::where('user_id', $userId)->delete();
        $order = Order::create([
            "orders_userid"        => $userId,
            "orders_price"         => $request->input("orderPrice", 0.00),
            "orders_coupon"        => $request->input("orderCoupon", 0),
            "orders_pricetotal"    => $request->input("orderPriceTotal", 0.00),
            "orders_date"          => now(),
            "orders_location"      => 1,
            "orders_delivery_type" => 0,
            "orders_delivery_price" => 0.00,
            "orders_status"        => "pending",
            "orders_delivery"      => null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Cart checkout success',
            "order" => $order
        ]);
    }



    public function removeProduct(Request $request)
    {
        $cartItem = Cart::where('user_id', $request->input('user_id'))
            ->where('product_id', $request->input('product_id'))
            ->first();

        if ($cartItem) {
            if ($cartItem->quantity > 1) {
                $cartItem->decrement('quantity');
            } else {
                $cartItem->delete();
            }
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Product removed from the cart',
        ]);
    }
    public function getProduct(Request $request)
    {

        $userId = $request->input("user_id");
        $cart = Cart::with('product')->where('user_id', $userId)->get();
        $number = Cart::where('user_id', $userId)->sum('quantity');

        return response()->json([
            'status' => 'success',
            'cart' => $cart,
            'number' => $number
        ]);
    }


    public function garbageIcon(Request $request)
    {

        $cartItem = Cart::where('user_id', $request->input('user_id'))
            ->where('product_id', $request->input('product_id'))
            ->first();

        $cartItem->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Removed product success',
        ]);
    }
    public function productQuantity(Request $request)
    {

        $cartItem = Cart::where('user_id', $request->input('user_id'))
            ->where('product_id', $request->input('product_id'))->value('quantity') ?? 0;

        $favorites = Favorite::where('user_id', $request->input('user_id'))->where('product_id', $request->input('product_id'))->where('articales_or_product', 0)->exists();

        return response()->json([
            "status" => $cartItem,
            "favorite" => $favorites,
        ]);
    }
}
