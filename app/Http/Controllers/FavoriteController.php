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

    public function getFavorite()
    {
        $favorites = Favorite::all();
        return response()->json(['favorites' => $favorites]);
    }

    public function checkFavorite(Request $request)
    {
        $userId = $request->input('user_id');
        $articleIds = Favorite::where('user_id', $userId)
            ->pluck('article_id');
        return response()->json([
            'user_id' => $userId,
            'favorites' => $articleIds
        ]);
    }
}
