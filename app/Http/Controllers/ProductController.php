<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function getAllProducts()
    {
        $products = Product::all();
        return response()->json(['products' => $products]);
    }
    public function getOnSaleProducts(Request $request)
    {
        $filterByPrice = false;

        $products = Product::query()
            ->whereColumn('product_price', '!=', 'product_newprice')->inRandomOrder()
            ->get();
        return response()->json(['products' => $products]);
    }
    public function getSaleProducts(Request $request)
    {
        $filterByPrice = false;

        $products = Product::query()
            ->whereColumn('product_price', '=', 'product_newprice')->inRandomOrder()
            ->get();
        return response()->json(['products' => $products]);
    }
    public function addProduct(Request $request)
    {
        $file = $request->file('product_photo');
        $originalName = $file->getClientOriginalName();
        $newName = now()->format('YmdHi') . '_' . $originalName;
        $path = $file->storeAs('uploads', $newName, 'public');

        $newProduct = Product::create(
            [
                'product_name'         => $request->input("name"),
                'product_desc'         => $request->input("desc"),
                'product_quantity'         => $request->input("quantity"),
                'product_price'         => $request->input("price"),
                'product_rating'         => $request->input("rating"),
                'product_ml_or_pcs'         => $request->input("bool"),
                'product_photo' => $path,
            ]
        );
        return $newProduct;
    }
    public function getProductsWithFavorites(Request $request)
    {
        $userId = $request->input('id');

        $productsWithFavorites = DB::select("
        SELECT 
            p.id as product_id,
            p.product_name,
            p.product_photo,
            p.product_desc,
            p.product_quantity,
            p.product_price,
            p.product_newprice,
            p.product_rating,
            p.product_ml_or_pcs,
            p.created_at,
            1 as is_favorite
        FROM products p
        INNER JOIN favorites f 
            ON p.id = f.product_id 
            AND f.user_id = ?
        -- ORDER BY p.created_at DESC
    ", [$userId]);

        return response()->json([
            'success' => true,
            'user_id' => $userId,
            'products' => $productsWithFavorites
        ]);
    }
}
