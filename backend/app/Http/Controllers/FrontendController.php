<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;

class FrontendController extends Controller
{
    public function index()
    {
        // Kategori beserta 4 artikel (untuk grid kategori)
        $categories = Category::active()->with(['articles' => function($query) {
            $query->where('status', 'published')
                  ->orderBy('created_at', 'desc');
        }])->ordered()->get();

        $groupedCategories = $categories->map(function($category) {
            $category->setRelation('articles', $category->articles->take(4));
            return $category;
        })->filter(function($category) {
            return $category->articles->count() > 0;
        });

        // Headline (Artikel Featured atau Terbaru)
        $headlineArticles = Article::with(['category', 'author'])
            ->published()
            ->where('is_featured', true)
            ->latest()
            ->take(5)
            ->get();
            
        // Fallback jika tidak ada featured
        if ($headlineArticles->count() < 5) {
            $additional = Article::with(['category', 'author'])
                ->published()
                ->whereNotIn('id', $headlineArticles->pluck('id'))
                ->latest()
                ->take(5 - $headlineArticles->count())
                ->get();
            $headlineArticles = $headlineArticles->concat($additional);
        }

        // Berita Terkini
        $latestArticles = Article::with(['category', 'author'])
            ->published()
            ->whereNotIn('id', $headlineArticles->pluck('id')->take(1)) // exclude only the main hero
            ->latest()
            ->take(6)
            ->get();

        // Terpopuler (Bulan ini)
        $popularArticles = Article::with('category')
            ->published()
            ->orderByDesc('view_count')
            ->take(5)
            ->get();

        // Trending Topic (Tag Populer)
        $trendingTags = \App\Models\Tag::withCount(['articles' => function($q) {
                $q->published();
            }])
            ->having('articles_count', '>', 0)
            ->orderByDesc('articles_count')
            ->take(7)
            ->get();

        return view('welcome', compact('groupedCategories', 'headlineArticles', 'latestArticles', 'popularArticles', 'trendingTags'));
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
        $category = Category::active()->where('slug', $slug)->firstOrFail();
        
        $articles = Article::with(['category', 'author'])
            ->published()
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(12);

        return view('category', compact('category', 'articles'));
    }
}
