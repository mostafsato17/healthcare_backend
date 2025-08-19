<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Http\Request;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function getArticlesWithFavorites(Request $request)
    // {
    //     // Validate the request
    //     $request->validate([
    //         'id' => 'required|integer|exists:users,id'
    //     ]);

    //     $userId = $request->input('id');

    //     // Method 1: Using Raw SQL Query (similar to the SQL view)
    //     $articlesWithFavorites = DB::select("
    //         SELECT 
    //             a.id as article_id,
    //             a.title,
    //             a.text,
    //             a.created_at,
    //             CASE 
    //                 WHEN f.article_id IS NOT NULL THEN 1 
    //                 ELSE 0 
    //             END as is_favorite
    //         FROM articles a
    //         LEFT JOIN favorites f ON a.id = f.article_id AND f.user_id = ?
    //       --  ORDER BY a.created_at DESC
    //     ", [$userId]);

    //     return response()->json([
    //         'success' => true,
    //         'user_id' => $userId,
    //         'articles' => $articlesWithFavorites
    //     ]);
    // }

    // public function showFavorite(): void
    // {
    //     DB::statement("
    //     CREATE OR REPLACE VIEW articale_favorites_view AS SELECT 
    //     articles.id AS articles_id,
    //     articles.title,
    //     articles.text,
    //     favorites.user_id,
    //     CASE 
    //     WHEN favorites.id IS NOT NULL THEN 1
    //     ELSE 0
    //     END AS is_favorited FROM articles LEFT JOIN favorites ON articles.id = favorites.article.id
    //     ");
    // }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS article_favorite_views");
    }
};
