<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Article;
use App\Models\Product;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $search = $request->get('search');

        if (!$search || strlen($search) < 2) {
            return response()->json([
                'message' => 'Search search is too short.',
                'received' => $search,
            ], 400);
        }


        $doctors = \App\Models\Doctor::where('doctor_name', 'like', "%$search%")->get();

        // $products = \App\Models\Product::where('product_name', 'like', "%$search%")->get();

        $articles = \App\Models\Article::where('title', 'like', "%$search%")->get();



        return response()->json([
            'doctors'  => $doctors,
            'articles' => $articles,
            // 'products' => $products,
        ]);
    }



    public function productsSearch(Request $request) 
    {

        $productSearch = $request->get('search');
        if (!$productSearch || strlen($productSearch) < 1) {
            return response()->json([
                'message' => 'The search is empty',
                'received' => $productSearch,
            ], 400);
        }
        $products = \App\Models\Product::where('product_name', 'like', "%$productSearch%")->get();

        return response()->json([
            'products' => $products,
        ]);
    }
}
