@props([
    'category' => '',
    'title' => '',
    'excerpt' => '',
    'date' => '',
    'readTime' => '',
    'author' => '',
    'featured' => false,
    'stagger' => 1,
])

<article class="card-dark bg-surface border border-border group cursor-pointer animate-in animate-in--up stagger-{{ $stagger }} {{ $featured ? 'lg:grid lg:grid-cols-2' : '' }}">
    {{-- Image Placeholder — dark geometric --}}
    <div class="relative {{ $featured ? 'aspect-[4/3] lg:aspect-auto' : 'aspect-[16/10]' }} bg-black-alt overflow-hidden">
        <div class="absolute inset-0 dot-grid dot-grid--dense opacity-60"></div>
        <div class="absolute top-4 left-4">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="text-white/10"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
        </div>
    </div>

    {{-- Content --}}
    <div class="p-6 md:p-8 flex flex-col justify-center">
        <div class="flex items-center gap-3 mb-3">
            <span class="text-[11px] font-medium tracking-widest uppercase text-white-tertiary">{{ $category }}</span>
            <span class="w-1 h-1 bg-white/15"></span>
            <span class="text-xs text-white-tertiary">{{ $date }}</span>
        </div>
        <h3 class="text-base font-semibold text-white mb-2 tracking-tight group-hover:text-white-secondary transition-colors">{{ $title }}</h3>
        <p class="text-sm text-white-secondary leading-relaxed mb-4">{{ $excerpt }}</p>
        <div class="flex items-center justify-between">
            <span class="text-xs text-white-tertiary">{{ $author }} &middot; {{ $readTime }} read</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-white-tertiary group-hover:translate-x-1 transition-transform"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </div>
    </div>
</article>
