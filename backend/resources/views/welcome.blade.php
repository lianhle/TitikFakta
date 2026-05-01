@extends('layouts.app')

@section('title', 'TitikFakta - Portal Berita Digital')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-10 text-center">
        <h1 class="font-display font-black text-4xl text-ink tracking-tight mb-2">Berita Terkini</h1>
        <p class="text-grayLight text-lg">Informasi terbaru dari berbagai kategori pilihan</p>
    </div>

    @forelse($groupedCategories as $category)
        <div class="mb-12">
            {{-- Category Header --}}
            <div class="flex items-center justify-between border-b-2 border-grayDark pb-3 mb-6">
                <h2 class="font-display font-bold text-2xl text-ink uppercase tracking-wider relative">
                    {{ $category->name }}
                    <span class="absolute -bottom-[3px] left-0 w-1/2 h-[3px] bg-brand"></span>
                </h2>
                <a href="{{ route('category.show', $category->slug) }}" class="text-sm font-semibold text-brand hover:text-brandDark transition-colors">
                    Lihat Semua &rarr;
                </a>
            </div>

            {{-- 2-Column Grid for Articles --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($category->articles as $article)
                    <article class="flex flex-col group bg-white border border-grayDark/20 rounded-xl overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        {{-- Image Fallback Logic --}}
                        <a href="{{ route('article.show', $article->slug) }}" class="block overflow-hidden relative aspect-[16/9]">
                            @php
                                $imageUrl = $article->cover_image ? (Str::startsWith($article->cover_image, ['http://', 'https://']) ? $article->cover_image : asset('storage/' . ltrim($article->cover_image, '/'))) : 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&q=80&w=800&h=450';
                            @endphp
                            <img src="{{ $imageUrl }}" 
                                 alt="{{ $article->title }}" 
                                 class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                            
                            {{-- Optional Tag overlay --}}
                            <div class="absolute top-4 left-4 bg-ink/80 backdrop-blur-sm text-paper text-xs font-bold px-3 py-1 rounded">
                                {{ $article->created_at->diffForHumans() }}
                            </div>
                        </a>
                        
                        {{-- Article Content --}}
                        <div class="p-6 flex-1 flex flex-col">
                            <h3 class="font-display font-bold text-xl text-ink leading-tight mb-3 group-hover:text-brand transition-colors">
                                <a href="{{ route('article.show', $article->slug) }}">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            
                            {{-- Excerpt Logic --}}
                            @php
                                $excerpt = $article->excerpt ?? strip_tags($article->body);
                            @endphp
                            <p class="text-grayMid text-sm leading-relaxed mb-4 line-clamp-3">
                                {{ Str::limit($excerpt, 100) }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    @empty
        <div class="text-center py-20 bg-grayDark/5 rounded-2xl">
            <svg class="w-16 h-16 text-grayLight mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
            <h3 class="text-xl font-bold text-ink mb-2">Belum Ada Artikel</h3>
            <p class="text-grayLight">Saat ini belum ada artikel yang dipublikasikan.</p>
        </div>
    @endforelse
</div>
@endsection
