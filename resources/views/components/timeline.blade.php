@props([
    'date' => '',
    'title' => '',
    'description' => '',
    'isLast' => false,
    'stagger' => 1,
])

<div class="relative pl-8 animate-in animate-in--up stagger-{{ $stagger }}">
    {{-- Dot — white, small --}}
    <div class="absolute left-[-3px] top-1.5 w-1.5 h-1.5 bg-white z-[1]"></div>

    {{-- Content --}}
    <span class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-2 block">{{ $date }}</span>
    <h3 class="text-base font-semibold text-white mb-2">{{ $title }}</h3>
    <p class="text-sm text-white-secondary leading-relaxed{{ !$isLast ? ' mb-10' : '' }}">{{ $description }}</p>
</div>
