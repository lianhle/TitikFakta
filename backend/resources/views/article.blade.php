@extends('layouts.app')

@section('title', $article->title . ' - TitikFakta')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    
    <!-- Breadcrumb -->
    <nav class="flex text-xs font-mono text-grayDark mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Beranda</a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-grayLight mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <a href="{{ route('category.show', $article->category->slug) }}" class="hover:text-brand transition-colors">{{ $article->category->name }}</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-grayLight mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <span class="text-grayDark line-clamp-1 max-w-[200px] md:max-w-none">{{ Str::limit($article->title, 50) }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 relative">
        
        <!-- Left Sidebar: Share (Sticky) -->
        <div class="hidden lg:block lg:col-span-1">
            <div class="sticky top-24 flex flex-col items-center space-y-4">
                <span class="text-[0.65rem] font-mono tracking-widest text-grayDark uppercase mb-2" style="writing-mode: vertical-rl;">Bagikan</span>
                <div class="w-[2px] h-12 bg-grayLight mb-2"></div>
                
                <!-- Share Buttons -->
                <button aria-label="Share to WhatsApp" class="w-10 h-10 rounded-full border border-grayLight flex items-center justify-center text-grayMid hover:bg-[#25D366] hover:text-white hover:border-[#25D366] transition-all">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                </button>
                <button aria-label="Share to X" class="w-10 h-10 rounded-full border border-grayLight flex items-center justify-center text-grayMid hover:bg-black hover:text-white hover:border-black transition-all">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </button>
                <button aria-label="Copy Link" class="w-10 h-10 rounded-full border border-grayLight flex items-center justify-center text-grayMid hover:bg-grayLight hover:text-ink transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                </button>
            </div>
        </div>

        <!-- Center: Article Content -->
        <article class="lg:col-span-7">
            
            <h1 class="font-display font-black text-4xl md:text-5xl lg:text-[3.5rem] leading-[1.1] tracking-tight text-ink mb-6">
                {{ $article->title }}
            </h1>

            <div class="flex flex-wrap items-center justify-between border-y border-grayLight py-4 mb-8 gap-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full overflow-hidden mr-3 bg-cream flex items-center justify-center font-bold text-brand">
                        @if($article->author && $article->author->avatar)
                        <img src="{{ Storage::url($article->author->avatar) }}" alt="{{ $article->author->name }}" class="w-full h-full object-cover">
                        @else
                        {{ substr($article->author->name ?? 'A', 0, 1) }}
                        @endif
                    </div>
                    <div>
                        <div class="font-bold text-sm text-ink">{{ $article->author->name ?? 'Redaksi' }}</div>
                        <div class="font-mono text-[0.65rem] text-brand uppercase tracking-widest">{{ $article->author->role->name ?? 'Penulis' }}</div>
                    </div>
                </div>
                
                <div class="flex flex-col md:items-end font-mono text-[0.7rem] text-grayDark space-y-1">
                    <div><span class="font-bold text-grayDark">Dipublikasikan:</span> {{ $article->published_at ? $article->published_at->format('d F Y, H:i') . ' WIB' : '' }}</div>
                    <div><span class="font-bold text-grayDark">Waktu Baca:</span> {{ $article->read_time_min }} Menit</div>
                </div>
            </div>

            <!-- Cover Image -->
            @if($article->cover_image)
            <figure class="mb-10">
                <div class="w-full aspect-[16/9] overflow-hidden rounded bg-grayLight">
                    @php
                        $coverUrl = Str::startsWith($article->cover_image, ['http://', 'https://']) 
                            ? $article->cover_image 
                            : asset('storage/' . ltrim($article->cover_image, '/'));
                    @endphp
                    <img src="{{ $coverUrl }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                </div>
                @if($article->cover_caption)
                <figcaption class="mt-3 text-xs font-mono text-grayDark italic text-center">
                    {{ $article->cover_caption }}
                </figcaption>
                @endif
            </figure>
            @endif

            <!-- Video -->
            @if($article->video_type)
            <div class="mb-10 w-full overflow-hidden rounded bg-black flex justify-center">
                @if($article->video_type === 'youtube' && $article->video_url)
                    <div class="relative w-full pb-[56.25%] h-0">
                        <iframe src="{{ $article->video_url }}" class="absolute top-0 left-0 w-full h-full border-none" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                @elseif($article->video_type === 'upload' && $article->video_url)
                    <video controls class="w-full max-h-[600px] object-contain bg-black">
                        <source src="{{ asset('storage/' . $article->video_url) }}">
                        Browser Anda tidak mendukung tag video.
                    </video>
                @endif
            </div>
            @if($article->video_caption)
            <p class="mb-10 -mt-6 text-xs font-mono text-grayDark italic text-center">
                {{ $article->video_caption }}
            </p>
            @endif
            @endif

            <!-- Content Body (Rich Text) -->
            <div class="prose prose-lg prose-red prose-headings:font-display prose-headings:font-bold prose-headings:text-ink prose-p:font-serif prose-p:text-grayDark prose-p:leading-relaxed prose-a:text-blueLink prose-a:no-underline hover:prose-a:underline prose-img:rounded max-w-none">
                {!! $article->body !!}
            </div>

            <!-- Tags -->
            @if($article->tags && $article->tags->count() > 0)
            <div class="mt-12 pt-8 border-t border-grayLight">
                <h4 class="font-mono text-sm tracking-widest text-grayDark uppercase font-bold mb-4">Topik Terkait:</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($article->tags as $tag)
                    <a href="#" class="text-sm px-4 py-1.5 bg-cream rounded-sm text-grayDark hover:bg-brand hover:text-white transition-colors">#{{ $tag->name }}</a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Author Full Box -->
            <div class="mt-12 bg-white border border-grayLight rounded p-6 flex flex-col md:flex-row items-center md:items-start gap-6">
                <div class="w-24 h-24 rounded-full object-cover border-4 border-cream flex-shrink-0 flex items-center justify-center bg-grayLight text-3xl font-bold text-grayDark overflow-hidden">
                    @if($article->author && $article->author->avatar)
                    <img src="{{ Storage::url($article->author->avatar) }}" alt="{{ $article->author->name }}" class="w-full h-full object-cover">
                    @else
                    {{ substr($article->author->name ?? 'A', 0, 1) }}
                    @endif
                </div>
                <div class="text-center md:text-left">
                    <h4 class="font-display font-bold text-xl text-ink">{{ $article->author->name ?? 'Redaksi' }}</h4>
                    <p class="font-mono text-xs text-brand uppercase tracking-widest mt-1 mb-3">{{ $article->author->role->name ?? 'Penulis' }}</p>
                    <p class="font-serif text-sm text-grayDark mb-4">{{ $article->author->bio ?? 'Bergabung bersama TitikFakta untuk menyajikan berita terpercaya.' }}</p>
                </div>
            </div>

        </article>

        <!-- Right Sidebar -->
        <aside class="lg:col-span-4 hidden lg:block">
            


            <!-- Terpopuler (can be imported as a component later) -->
            <div class="bg-white border border-grayLight rounded p-6 mt-10">
                <h3 class="font-mono text-sm tracking-widest text-brand uppercase font-bold mb-6 flex items-center">
                    Berita Populer
                </h3>
                
                <div class="space-y-6">
                    @php
                        $popularArticlesSidebar = \App\Models\Article::published()->popular('30d')->take(4)->get();
                    @endphp
                    @foreach($popularArticlesSidebar as $index => $pArticle)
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

    <!-- Related Posts -->
    <div class="mt-20 pt-10 border-t-2 border-brand">
        <h2 class="font-display font-bold text-3xl text-ink tracking-tight mb-8">Berita Terkait</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedArticles as $rArticle)
                <x-article-card :article="$rArticle" />
            @endforeach
        </div>
    </div>

    <!-- Mobile Sticky Share Bar (Only visible on small screens) -->
    <div class="lg:hidden fixed bottom-12 left-0 w-full bg-white border-t border-grayLight px-4 py-3 flex justify-between items-center z-40 shadow-[0_-4px_10px_rgba(0,0,0,0.05)]">
        <span class="text-xs font-mono tracking-widest text-grayDark uppercase font-bold">Bagikan:</span>
        <div class="flex space-x-3">
            <button class="w-8 h-8 rounded-full bg-[#25D366] text-white flex items-center justify-center">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            </button>
            <button class="w-8 h-8 rounded-full bg-black text-white flex items-center justify-center">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </button>
            <button class="w-8 h-8 rounded-full bg-grayLight text-ink flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
            </button>
        </div>
    </div>

</div>
@endsection
