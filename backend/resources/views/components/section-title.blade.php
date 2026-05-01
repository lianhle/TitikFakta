@props(['num' => '01', 'title' => 'Section Title', 'link' => null])

<div class="flex items-center justify-between mb-8 pb-3 border-b-2 border-brand">
    <div class="flex items-baseline space-x-3">
        <span class="font-mono text-sm font-medium text-brand bg-brand/10 px-2 py-0.5 rounded-sm tracking-widest">{{ $num }}</span>
        <h2 class="font-display font-bold text-2xl md:text-3xl text-ink tracking-tight">
            {{ $title }}
        </h2>
    </div>
    
    @if($link)
        <a href="{{ $link }}" class="hidden md:inline-flex items-center text-sm font-bold font-mono tracking-widest uppercase text-brand hover:text-brandDark transition-colors group">
            Lihat Semua
            <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
        </a>
    @endif
</div>
