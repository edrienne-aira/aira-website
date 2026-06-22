@props([
    'icon' => '',
    'title' => '',
    'description' => '',
    'link' => null,
    'stagger' => 1,
    'benefits' => [],
    'useCases' => [],
])

<div class="card-dark bg-surface border border-border p-8 md:p-10 animate-in animate-in--up stagger-{{ $stagger }} group">
    {{-- Glass shimmer overlay on hover --}}
    <div class="glass-shimmer" aria-hidden="true"></div>
    @if($icon)
        <div class="relative z-[1] flex items-center justify-center w-12 h-12 border border-border mb-6 text-white-tertiary">
            {!! $icon !!}
        </div>
    @endif

    <h3 class="relative z-[1] text-lg font-semibold text-white mb-3 tracking-tight">{{ $title }}</h3>
    <p class="relative z-[1] text-sm text-white-secondary leading-relaxed mb-5">{{ $description }}</p>

    @if(count($benefits))
        <ul class="relative z-[1] space-y-2.5 mb-5 list-none p-0">
            @foreach($benefits as $benefit)
                <li class="flex items-start gap-2.5 text-sm text-white-secondary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    {{ $benefit }}
                </li>
            @endforeach
        </ul>
    @endif

    @if(count($useCases))
        <div class="relative z-[1] flex flex-wrap gap-2 mb-5">
            @foreach($useCases as $tag)
                <span class="text-xs font-medium px-3 py-1.5 bg-black border border-border text-white-tertiary">{{ $tag }}</span>
            @endforeach
        </div>
    @endif

    @if($link)
        <a href="{{ $link }}" class="relative z-[1] inline-flex items-center gap-2 text-sm font-medium text-white-secondary hover:text-white transition-colors group no-underline">
            Learn more
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="group-hover:translate-x-0.5 transition-transform"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
    @endif
</div>
