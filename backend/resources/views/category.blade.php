@extends('layouts.app')

@section('title', 'Berita Nasional Terbaru Hari Ini - TitikFakta')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    
    <!-- Category Header -->
    <div class="mb-10 pb-8 border-b border-grayLight">
        <nav class="flex text-xs font-mono text-grayDark mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Beranda</a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-grayLight mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                        </svg>
                        <span class="text-grayDark font-bold">{{ $category->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <h1 class="font-display font-black text-4xl md:text-5xl tracking-tight text-ink mb-3">
            {{ $category->name }}
        </h1>
        @if($category->description)
        <p class="font-serif text-grayDark text-lg max-w-3xl">
            {{ $category->description }}
        </p>
        @endif

    
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        
        <!-- Left: Article List -->
        <div class="lg:col-span-8">
            
            @if($articles->currentPage() == 1 && $articles->count() > 0)
            <!-- Featured Category Article -->
            <div class="mb-10">
                <x-article-card :featured="true" :article="$articles->first()" />
            </div>
            @endif



            <!-- List Articles -->
            <div class="space-y-8 mb-12">
                @forelse(($articles->currentPage() == 1 ? $articles->skip(1) : $articles) as $article)
                    <article class="flex flex-col md:flex-row gap-6 group border-b border-grayLight pb-8">
                        <a href="{{ route('article.show', $article->slug) }}" class="flex-shrink-0 w-full md:w-1/3 aspect-[4/3] md:aspect-[4/3] overflow-hidden rounded relative">
                            <img src="{{ $article->cover_image ? (Str::startsWith($article->cover_image, ['http://', 'https://']) ? $article->cover_image : asset('storage/' . ltrim($article->cover_image, '/'))) : 'https://via.placeholder.com/600x450.png?text=No+Image' }}" alt="{{ $article->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                        </a>
                        <div class="flex-1 flex flex-col">
                            <div class="flex items-center text-xs font-mono text-grayDark mb-2 space-x-3">
                                <span class="font-bold text-brand uppercase tracking-widest">{{ $article->category->name }}</span>
                                <span class="w-1 h-1 rounded-full bg-grayLight"></span>
                                <span>{{ $article->published_at ? $article->published_at->diffForHumans() : '' }}</span>
                            </div>
                            <a href="{{ route('article.show', $article->slug) }}" class="block group-hover:text-brand transition-colors">
                                <h3 class="font-display font-bold text-xl leading-tight text-ink mb-2">
                                    {{ $article->title }}
                                </h3>
                                <p class="text-grayDark text-sm line-clamp-2 mb-3 font-serif">
                                    {{ $article->excerpt }}
                                </p>
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="text-grayDark italic">Belum ada artikel di kategori ini.</p>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $articles->links() }}
            </div>

        </div>

        <!-- Right: Sidebar -->
        <aside class="lg:col-span-4">
            


            <!-- Terpopuler (can be imported as a component later) -->
            <div class="bg-white border border-grayLight rounded p-6 mt-10">
                <h3 class="font-mono text-sm tracking-widest text-brand uppercase font-bold mb-6 flex items-center">
                    Terpopuler Nasional
                </h3>
                
                <div class="space-y-6">
                    @php
                        $popularCategoryArticles = \App\Models\Article::published()
                            ->where('category_id', $category->id)
                            ->popular('30d')
                            ->take(5)
                            ->get();
                    @endphp
                    @foreach($popularCategoryArticles as $index => $pArticle)
                        <a href="{{ route('article.show', $pArticle->slug) }}" class="flex group">
                            <div class="flex-shrink-0 mr-4">
                                <span class="font-display font-black text-3xl text-grayLight group-hover:text-brand transition-colors">0{{ $index + 1 }}</span>
                            </div>
                            <div>
                                <h4 class="font-serif font-semibold text-ink group-hover:text-brand transition-colors line-clamp-2 leading-snug">
                                    {{ $pArticle->title }}
                                </h4>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>

    </div>
</div>
@endsection
