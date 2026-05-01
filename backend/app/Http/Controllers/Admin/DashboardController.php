<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'     => Article::count(),
            'published' => Article::where('status', 'published')->count(),
            'draft'     => Article::where('status', 'draft')->count(),
            'pending'   => Article::where('status', 'pending_review')->count(),
            'in_review' => Article::where('status', 'in_review')->count(),
            'scheduled' => Article::where('status', 'scheduled')->count(),
        ];

        $recentArticles = Article::with(['author', 'category'])
            ->latest('updated_at')
            ->limit(8)
            ->get();

        $popularArticles = Article::published()
            ->orderBy('view_count', 'desc')
            ->limit(5)
            ->get();

        $totalUsers = User::where('is_active', true)->count();
        $totalCategories = Category::count();

        return view('admin.dashboard', compact(
            'stats', 'recentArticles', 'popularArticles', 'totalUsers', 'totalCategories'
        ));
    }
}
