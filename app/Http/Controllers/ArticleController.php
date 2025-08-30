<?php

namespace App\Http\Controllers;
 
use App\Models\ArticleFavoriteView; 
use Illuminate\Support\Facades\DB;
use App\Models\Article;
use Illuminate\Http\Request;
 
class ArticleController extends Controller
{
    public function getArticlesWithFavorites(Request $request)
    {
        $userId = $request->input('id');
        $articlesWithFavorites = DB::select("
            SELECT 
                a.id as article_id,
                a.title,
                a.text,
                a.created_at,
                CASE 
                    WHEN f.article_id IS NOT NULL THEN 1 
                    ELSE 0 
                END as is_favorite
            FROM articles a
            LEFT JOIN favorites f ON a.id = f.article_id AND f.user_id = ?
          --  ORDER BY a.created_at DESC
        ", [$userId]);

        return response()->json([
            'success' => true,
            'user_id' => $userId,
            'articles' => $articlesWithFavorites
        ]);
    }

    function addArticle(Request $request)  
    {
        $file = $request->file('article_photo');

        $originalName = $file->getClientOriginalName();

        $newName = now()->format('YmdHi') . '_' . $originalName;

        $path = $file->storeAs('uploads', $newName, 'public');


        $newArticle = Article::create(
            [

                'title'         => $request->input("title"),
                'text'          => $request->input("text"),
                'article_photo' => $path,
            ]
        );
        return $newArticle;
    }


    public function getAllArticles()
    {
        $articles = Article::all();
        return response()->json(['articles' => $articles]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(Article $article) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article) {}
}
