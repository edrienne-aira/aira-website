@php
    $headline = $headline ?? 'Ready to Build the Future?';
    $description = $description ?? 'Partner with AIRA to deploy AI that transforms your most complex challenges into decisive advantage.';
    $buttonText = $buttonText ?? 'Get in Touch';
    $buttonRoute = $buttonRoute ?? 'contact';
@endphp

<section class="relative bg-black py-28 md:py-36 overflow-hidden">
    {{-- Dot grid background --}}
    <div class="dot-grid"></div>

    <div class="relative z-[1] max-w-[700px] mx-auto px-6 text-center">
        <h2 class="word-reveal text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6 animate-in animate-in--up">
            {{ $headline }}
        </h2>
        <p class="text-base md:text-lg text-white-secondary leading-relaxed mb-10 max-w-lg mx-auto animate-in animate-in--up stagger-2">
            {{ $description }}
        </p>
        <div class="animate-in animate-in--up stagger-3">
            <a href="{{ route($buttonRoute) }}"
               class="btn-glow inline-flex items-center border border-white/25 text-white text-sm font-medium px-8 py-3 no-underline
                      hover:bg-white hover:text-black transition-all duration-200">
                {{ $buttonText }}
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>
