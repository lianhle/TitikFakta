@props([
    'article', 
    'featured' => false
])

<article class="flex flex-col h-full bg-white border border-grayLight rounded-xl overflow-hidden hover:shadow-lg transition-shadow duration-300">
    <!-- Image -->
    <a href="{{ route('article.show', $article->slug ?? '#') }}" class="block relative aspect-[16/9] overflow-hidden group">
        <img 
            src="{{ $article->cover_image ? (Str::startsWith($article->cover_image, ['http://', 'https://']) ? $article->cover_image : asset('storage/' . ltrim($article->cover_image, '/'))) : 'https://via.placeholder.com/800x450.png?text=TitikFakta' }}" 
            alt="{{ $article->title ?? 'Article Image' }}" 
            class="object-cover w-full h-full transform group-hover:scale-105 transition-transform duration-500"
            loading="lazy"
        >
        @if($article->category)
            <span class="absolute top-3 left-3 bg-brand text-paper text-[0.62rem] font-mono uppercase tracking-widest px-2 py-1 rounded-sm shadow-sm z-10">
                {{ $article->category->name }}
            </span>
        @endif
    </a>

    <!-- Content -->
    <div class="p-5 flex flex-col flex-grow">
        <!-- Meta: Date & Read Time -->
        <div class="flex items-center text-xs font-mono text-grayDark mb-3 space-x-3">
            <span>{{ $article->published_at ? $article->published_at->diffForHumans() : 'Hari ini' }}</span>
            <span class="w-1 h-1 rounded-full bg-grayLight"></span>
            <span>{{ $article->read_time_min ?? '3' }} mnt baca</span>
        </div>

        <!-- Title -->
        <a href="{{ route('article.show', $article->slug ?? '#') }}" class="block flex-grow group">
            <h3 class="font-display font-bold {{ $featured ? 'text-2xl' : 'text-lg' }} leading-tight text-ink group-hover:text-brand transition-colors mb-2 line-clamp-3">
                {{ $article->title ?? 'Judul Artikel Tidak Tersedia' }}
            </h3>
            
            @if($featured && $article->excerpt)
                <p class="text-grayDark text-sm mt-3 line-clamp-2">
                    {{ $article->excerpt }}
                </p>
            @endif
        </a>

        <!-- Author -->
        <div class="mt-4 pt-4 border-t border-grayLight flex items-center">
            <div class="w-6 h-6 rounded-full bg-cream border border-grayLight flex items-center justify-center text-xs overflow-hidden mr-2">
                @if($article->author && $article->author->avatar)
                    <img src="{{ Storage::url($article->author->avatar) }}" alt="{{ $article->author->name }}" class="w-full h-full object-cover">
                @else
                    <span class="font-mono text-brand">{{ substr($article->author->name ?? 'R', 0, 1) }}</span>
                @endif
            </div>
            <span class="text-xs font-semibold text-ink">{{ $article->author->name ?? 'Redaksi' }}</span>
        </div>
    </div>
</article>
