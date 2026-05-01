<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        
        $articles = collect();

        if (!empty($query)) {
            $articles = Article::where('status', 'published')
                ->where(function ($q) use ($query) {
                    $q->where('title', 'LIKE', '%' . $query . '%')
                      ->orWhere('body', 'LIKE', '%' . $query . '%');
                })
                ->orderBy('published_at', 'desc')
                ->paginate(15)
                ->withQueryString();
        } else {
            $articles = Article::where('status', 'published')->orderBy('published_at', 'desc')->paginate(15);
        }

        // We may need to pass global variables if the layout expects them.
        // Assuming FrontendController or a View Composer handles global variables like $globalCategories.
        // If not, we fetch categories.
        $globalCategories = Category::where('is_active', true)->orderBy('order')->get();

        return view('search', compact('articles', 'query', 'globalCategories'));
    }
}
