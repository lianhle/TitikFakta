<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $globalSettings = \Illuminate\Support\Facades\Cache::remember('global_settings', 60*60, function () {
                return \App\Models\Setting::pluck('value', 'key')->toArray();
            });
            $globalCategories = \App\Models\Category::where('is_active', true)->orderBy('order', 'asc')->get();
            $globalTrendingTopics = \App\Models\TrendingTopic::active()->take(5)->get();
            
            // Breaking News if it exists (assuming the model exists and has active scope)
            $globalBreakingNews = null;
            if (class_exists(\App\Models\BreakingNews::class)) {
                $globalBreakingNews = \App\Models\BreakingNews::with('article')->active()->first();
            }

            $view->with(compact('globalCategories', 'globalSettings', 'globalTrendingTopics', 'globalBreakingNews'));
        });
    }
}
