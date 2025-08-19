<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function getAllProducts()
    {
        $products = Product::all();
        return response()->json(['products' => $products]);
    }
    public function getOnSaleProducts()
    {
        $filterByPrice = false;

        $users = Product::query()
            ->when($filterByPrice, function ($query) {
                return $query->whereColumn('product_price', 'product_newprice');
            })
            ->get();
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
}
