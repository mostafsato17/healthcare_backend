<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller
{
    public function addFavorite(Request $request)
    {
        $newFavorite = Favorite::create([
            'user_id' => $request->input("user_id"),
            'article_id' => $request->input("article_id"),
            'articales_or_product' => $request->input('articales_or_product', 1),

        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Favorites updated Success'
        ]);
    }

    public function removeFavorite(Request $request)
    {
        $userId = $request->input('user_id');
        $articleId = $request->input('article_id');

        DB::table('favorites')->where('user_id', $userId)->where('article_id', $articleId)->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Favorites updated removed'
        ]);
    }
    public function favoriteProduct(Request $request)
    {
        // $validated = $request->validate([
        //     'user_id'   => 'required|exists:users,id',
        //     'product_id' => 'required|exists:products,id',
        // ]);

        $favorite = Favorite::where('user_id', $request->input('user_id'))
            ->where('product_id', $request->input('product_id'))
            ->first();

        if ($favorite) {

            $favorite->delete();
            return response()->json([
                'status'  => 'success',
                'message' => 'Favorite removed successfully',
            ]);
        }

        Favorite::create([
            'user_id'             => $request->input('user_id'),
            'product_id'          => $request->input('product_id'),
            'articales_or_product' => 0,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Favorite added successfully',
        ]);
    }


    // public function removeFavoriteProduct(Request $request)
    // {
    //     $userId = $request->input('user_id');
    //     $productId = $request->input('product_id');

    //     DB::table('favorites')->where('user_id', $userId)->where('product_id', $productId)->delete();
    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Favorites updated removed'
    //     ]);
    // }

    public function getFavorite()
    {
        $favorites = Favorite::all();
        return response()->json(['favorites' => $favorites]);
    }
    // public function isProductFavorite(Request $request)
    // {
    //     $userId = $request->input('user_id');
    //     $productId = $request->input('product_id');
    //     // $isProduct = "0";
    //     $favorites = Favorite::where('user_id', $userId)->where('product_id', $productId)->where('articales_or_product', 0)->exists();
    //     // DB::table('favorites')

    //     return response()->json(['favorites' => $favorites]);
    // }
}
