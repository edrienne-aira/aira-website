@props([
    'quote' => '',
    'author' => '',
    'role' => '',
    'company' => '',
    'stagger' => 1,
])

<blockquote class="animate-in animate-in--up stagger-{{ $stagger }}">
    {{-- Minimal mark — thin line instead of stars --}}
    <div class="w-8 h-px bg-white/20 mb-8"></div>
    <p class="text-xl md:text-2xl text-white font-light leading-relaxed mb-8">{{ $quote }}</p>
    <footer>
        <cite class="not-italic">
            <span class="block text-sm font-medium text-white">{{ $author }}</span>
            <span class="block text-sm text-white-tertiary">{{ $role }}, {{ $company }}</span>
        </cite>
    </footer>
</blockquote>
