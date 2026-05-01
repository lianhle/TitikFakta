<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;

class FrontendController extends Controller
{
    public function index()
    {
        // Mengambil kategori aktif beserta artikel terbarunya menggunakan eager loading
        // Menghindari N+1 Query
        $categories = Category::active()->with(['articles' => function($query) {
            $query->where('status', 'published')
                  ->orderBy('created_at', 'desc');
        }])->ordered()->get();

        // Filter kategori yang memiliki artikel dan batasi 2 artikel per kategori
        $groupedCategories = $categories->map(function($category) {
            $category->setRelation('articles', $category->articles->take(2));
            return $category;
        })->filter(function($category) {
            return $category->articles->count() > 0;
        });

        return view('welcome', compact('groupedCategories'));
    }

    public function article($slug)
    {
        $article = Article::with(['category', 'tags', 'author'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();
            
        // Increment view count
        $article->increment('view_count');

        $relatedArticles = Article::with(['category', 'author'])
            ->published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('article', compact('article', 'relatedArticles'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $articles = Article::with(['category', 'author'])
            ->published()
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(12);

        return view('category', compact('category', 'articles'));
    }
}
