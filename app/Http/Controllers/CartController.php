<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function addProduct(Request $request) 
    {
        $product = Cart::create([
            'user_id' => $request->input("user_id"),
            'product_id' => $request->input("product_id"), 

        ]);
        return response()->json([
            'status' => 'success',
            'message' => 'Product add to the cart success'
        ]);
    }
    public function removeProduct(Request $request)
    {
        $userId = $request->input('user_id');
        $productId = $request->input('product_id');

        DB::table('carts')->where('user_id', $userId)->where('product_id', $productId)->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Product has removed from the cart'
        ]);
    }
    public function getProduct()
    {
        $cart = Cart::all();
        return response()->json(['cart' => $cart]);
    }
}
