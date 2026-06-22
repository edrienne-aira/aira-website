@props([
    'industry' => '',
    'title' => '',
    'excerpt' => '',
    'metric' => '',
    'metricLabel' => '',
    'category' => '',
    'stagger' => 1,
    'link' => '#',
])

<article class="card-dark bg-surface border border-border group cursor-pointer animate-in animate-in--up stagger-{{ $stagger }}" data-category="{{ $category }}">
    {{-- Image Placeholder --}}
    <div class="relative aspect-[16/9] bg-black-alt overflow-hidden">
        <div class="absolute inset-0 dot-grid dot-grid--dense opacity-50"></div>
        {{-- Abstract data-viz pattern --}}
        <div class="absolute inset-0 flex items-center justify-center">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="text-white/8"><path d="M12 20h9"/><path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z"/></svg>
        </div>
    </div>

    {{-- Content --}}
    <div class="p-6 md:p-8">
        <div class="flex items-center gap-3 mb-3">
            <span class="text-[11px] font-medium tracking-widest uppercase text-white-tertiary">{{ $industry }}</span>
        </div>
        <h3 class="text-base font-semibold text-white mb-2 tracking-tight group-hover:text-white-secondary transition-colors">{{ $title }}</h3>
        <p class="text-sm text-white-secondary leading-relaxed mb-6">{{ $excerpt }}</p>

        {{-- Metric --}}
        @if($metric)
            <div class="border-t border-border pt-5 mb-5">
                <div class="text-2xl font-light text-white tracking-tighter">{{ $metric }}</div>
                <div class="text-xs text-white-tertiary mt-1">{{ $metricLabel }}</div>
            </div>
        @endif

        <a href="{{ $link }}" class="inline-flex items-center gap-2 text-sm font-medium text-white-secondary hover:text-white transition-colors no-underline group/link">
            View Case Study
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="group-hover/link:translate-x-0.5 transition-transform"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
    </div>
</article>
