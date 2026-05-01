@extends('layouts.app')

@section('title', 'Hasil Pencarian - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-10">
        <h1 class="font-display font-black text-3xl md:text-5xl text-ink mb-4 tracking-tight">
            Hasil Pencarian
        </h1>
        @if(!empty($query))
        <p class="text-grayLight text-lg">
            Menampilkan hasil untuk kata kunci: <span class="font-semibold text-ink">"{{ $query }}"</span>
        </p>
        @else
        <p class="text-grayLight text-lg">
            Silakan masukkan kata kunci untuk mencari artikel.
        </p>
        @endif
    </div>

    @if(!empty($query))
        @if($articles->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($articles as $article)
                    <article class="flex flex-col group">
                        <a href="{{ route('article.show', $article->slug) }}" class="block overflow-hidden rounded-xl mb-4 relative aspect-[4/3]">
                            @if($article->cover_image)
                                <img src="{{ Str::startsWith($article->cover_image, ['http://', 'https://']) ? $article->cover_image : asset('storage/' . ltrim($article->cover_image, '/')) }}" alt="{{ $article->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-grayDark/10 flex items-center justify-center transform group-hover:scale-105 transition-transform duration-500">
                                    <span class="text-grayLight">No Image</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-ink/10 group-hover:bg-transparent transition-colors duration-300"></div>
                        </a>
                        
                        <div class="flex-1 flex flex-col">
                            <div class="flex items-center gap-3 mb-3">
                                <a href="{{ route('category.show', $article->category->slug) }}" class="text-xs font-bold uppercase tracking-wider text-brand hover:text-brandDark">
                                    {{ $article->category->name }}
                                </a>
                                <span class="text-xs text-grayLight">
                                    {{ $article->published_at->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            
                            <h2 class="font-display font-bold text-xl text-ink leading-tight mb-3 group-hover:text-brand transition-colors">
                                <a href="{{ route('article.show', $article->slug) }}">
                                    {{ $article->title }}
                                </a>
                            </h2>
                            
                            <p class="text-grayLight text-sm line-clamp-3 mb-4">
                                {{ $article->excerpt ?? Str::limit(strip_tags($article->body), 150) }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $articles->links() }}
            </div>
        @else
            <div class="bg-grayDark/5 rounded-2xl p-12 text-center">
                <svg class="w-16 h-16 text-grayLight mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <h3 class="text-xl font-bold text-ink mb-2">Tidak ada hasil yang ditemukan</h3>
                <p class="text-grayLight">
                    Kami tidak dapat menemukan artikel yang cocok dengan kata kunci "{{ $query }}".<br>
                    Silakan coba dengan kata kunci lain.
                </p>
            </div>
        @endif
    @endif
</div>
@endsection
