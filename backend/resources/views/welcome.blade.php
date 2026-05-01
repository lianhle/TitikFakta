@extends('layouts.app')

@section('title', 'TitikFakta - Portal Berita Digital')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-10">

    <!-- Trending Topic -->
    @if(isset($trendingTags) && $trendingTags->count() > 0)
    <div class="flex flex-wrap items-center gap-3 mb-8 lg:mb-10 pb-4 border-b border-grayLight">
        <span class="font-bold text-brand uppercase text-sm tracking-widest flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            Trending:
        </span>
        <div class="flex flex-wrap gap-2">
            @foreach($trendingTags as $tag)
            <a href="{{ route('search.index', ['q' => $tag->name]) }}" class="text-xs font-semibold px-3 py-1.5 bg-white border border-grayLight rounded-full text-grayDark hover:bg-brand hover:text-white hover:border-brand transition-colors shadow-sm">
                #{{ $tag->name }}
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Headline Section -->
    @if(isset($headlineArticles) && $headlineArticles->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 mb-12 lg:mb-16">
        <!-- Main Headline (Left) -->
        <div class="lg:col-span-8">
            @php $mainHeadline = $headlineArticles->first(); @endphp
            <a href="{{ route('article.show', $mainHeadline->slug) }}" class="block relative group rounded-2xl overflow-hidden shadow-lg h-full min-h-[350px] md:min-h-[450px]">
                <img src="{{ $mainHeadline->cover_image ? (Str::startsWith($mainHeadline->cover_image, ['http://', 'https://']) ? $mainHeadline->cover_image : asset('storage/' . ltrim($mainHeadline->cover_image, '/'))) : 'https://via.placeholder.com/800x450.png?text=TitikFakta' }}" alt="{{ $mainHeadline->title }}" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/60 to-transparent"></div>
                <div class="absolute bottom-0 left-0 p-6 lg:p-10 w-full">
                    <span class="bg-brand text-paper text-xs font-bold uppercase tracking-widest px-3 py-1.5 rounded-md mb-4 inline-block shadow-md">
                        {{ $mainHeadline->category->name }}
                    </span>
                    <h2 class="font-display font-black text-3xl md:text-5xl text-white leading-tight mb-4 group-hover:text-grayLight transition-colors drop-shadow-lg">
                        {{ $mainHeadline->title }}
                    </h2>
                    <div class="flex items-center text-grayLight text-sm font-mono space-x-3 drop-shadow-md">
                        <span>{{ $mainHeadline->author->name ?? 'Redaksi' }}</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-brand"></span>
                        <span>{{ $mainHeadline->published_at ? $mainHeadline->published_at->diffForHumans() : 'Baru saja' }}</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Secondary Headlines (Right) -->
        <div class="lg:col-span-4 flex flex-col gap-4">
            @foreach($headlineArticles->skip(1)->take(4) as $secArticle)
            <a href="{{ route('article.show', $secArticle->slug) }}" class="flex gap-4 group bg-white p-3 rounded-2xl border border-grayLight hover:shadow-lg transition-all shadow-sm">
                <div class="w-28 h-24 md:w-32 md:h-28 flex-shrink-0 rounded-xl overflow-hidden relative">
                    <img src="{{ $secArticle->cover_image ? (Str::startsWith($secArticle->cover_image, ['http://', 'https://']) ? $secArticle->cover_image : asset('storage/' . ltrim($secArticle->cover_image, '/'))) : 'https://via.placeholder.com/600x450.png?text=TitikFakta' }}" alt="{{ $secArticle->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="flex-1 flex flex-col justify-center pr-2">
                    <span class="text-[0.65rem] font-bold uppercase text-brand tracking-widest mb-1.5">{{ $secArticle->category->name }}</span>
                    <h3 class="font-display font-bold text-ink leading-snug group-hover:text-brand transition-colors line-clamp-3 text-sm md:text-base">
                        {{ $secArticle->title }}
                    </h3>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
        <!-- Berita Terkini & Kategori (Main Content) -->
        <div class="lg:col-span-8">
            
            <!-- Berita Terkini -->
            @if(isset($latestArticles) && $latestArticles->count() > 0)
            <div class="mb-16">
                <div class="flex items-center justify-between border-b-2 border-ink pb-3 mb-8">
                    <h2 class="font-display font-bold text-3xl text-ink tracking-tight relative">
                        Berita Terkini
                        <span class="absolute -bottom-[3px] left-0 w-1/3 h-[3px] bg-brand"></span>
                    </h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($latestArticles as $article)
                        <x-article-card :article="$article" />
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Block Kategori -->
            @foreach($groupedCategories as $category)
                <div class="mb-16 bg-white rounded-2xl p-6 md:p-8 border border-grayLight shadow-sm">
                    <div class="flex items-center justify-between border-b border-grayLight pb-4 mb-8">
                        <h2 class="font-display font-bold text-2xl text-ink uppercase tracking-wider relative flex items-center">
                            <span class="w-1.5 h-6 bg-brand mr-3 rounded-sm"></span>
                            {{ $category->name }}
                        </h2>
                        <a href="{{ route('category.show', $category->slug) }}" class="text-xs font-bold text-grayDark hover:text-brand uppercase tracking-widest transition-colors flex items-center px-4 py-2 bg-grayLight/30 rounded-full">
                            Lihat Semua <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>

                    @if($category->articles->count() > 0)
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Artikel Utama Kategori -->
                            <div class="lg:col-span-1">
                                @php $catMain = $category->articles->first(); @endphp
                                <x-article-card :article="$catMain" :featured="true" />
                            </div>
                            
                            <!-- Artikel List Kategori -->
                            <div class="lg:col-span-1 flex flex-col gap-6">
                                @foreach($category->articles->skip(1)->take(3) as $catList)
                                <a href="{{ route('article.show', $catList->slug) }}" class="flex gap-4 group">
                                    <div class="w-24 h-24 md:w-32 md:h-28 flex-shrink-0 rounded-xl overflow-hidden relative shadow-sm">
                                        <img src="{{ $catList->cover_image ? (Str::startsWith($catList->cover_image, ['http://', 'https://']) ? $catList->cover_image : asset('storage/' . ltrim($catList->cover_image, '/'))) : 'https://via.placeholder.com/600x450.png?text=TitikFakta' }}" alt="{{ $catList->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                    </div>
                                    <div class="flex-1 flex flex-col justify-center">
                                        <h3 class="font-display font-bold text-ink leading-tight group-hover:text-brand transition-colors line-clamp-3 mb-2 md:text-lg">
                                            {{ $catList->title }}
                                        </h3>
                                        <div class="flex items-center text-xs text-grayDark font-mono space-x-2">
                                            <span>{{ $catList->published_at ? $catList->published_at->diffForHumans() : '' }}</span>
                                        </div>
                                    </div>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Sidebar Kanan -->
        <aside class="lg:col-span-4">
            <!-- Sidebar Terpopuler -->
            <div class="bg-white border border-grayLight rounded-2xl p-6 lg:p-8 shadow-sm">
                <h3 class="font-display font-black text-2xl text-ink tracking-tight mb-8 flex items-center pb-4 border-b border-grayLight">
                    <svg class="w-6 h-6 mr-2 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    Terpopuler
                </h3>
                
                <div class="space-y-6">
                    @forelse($popularArticles as $index => $pArticle)
                        <a href="{{ route('article.show', $pArticle->slug) }}" class="flex group relative">
                            <div class="flex-shrink-0 mr-4 mt-1">
                                <span class="font-display font-black text-4xl text-grayLight group-hover:text-brand transition-colors opacity-80">0{{ $index + 1 }}</span>
                            </div>
                            <div class="pb-6 {{ !$loop->last ? 'border-b border-grayLight/50' : '' }}">
                                <span class="text-[0.65rem] font-bold uppercase text-brand tracking-widest mb-1 block">{{ $pArticle->category->name }}</span>
                                <h4 class="font-serif font-semibold text-ink group-hover:text-brand transition-colors line-clamp-3 leading-snug md:text-lg">
                                    {{ $pArticle->title }}
                                </h4>
                            </div>
                        </a>
                    @empty
                        <p class="text-grayDark text-sm">Belum ada data populer.</p>
                    @endforelse
                </div>
            </div>
            

        </aside>
    </div>

</div>
@endsection
