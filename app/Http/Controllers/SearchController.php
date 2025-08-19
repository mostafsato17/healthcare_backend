<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Article;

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


        $articles = \App\Models\Article::where('title', 'like', "%$search%")->get();
        return response()->json([
            'doctors'  => $doctors,
            'articles' => $articles,
        ]);
    }
}
