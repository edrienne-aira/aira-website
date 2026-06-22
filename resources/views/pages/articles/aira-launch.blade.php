@extends('layouts.app')
@section('title', 'The Launch of the AIRA Command Center — AIRA Labs')
@section('content')
<section class="relative pt-32 pb-20 md:pt-40 md:pb-24 bg-black overflow-hidden border-b border-border">
    <div class="dot-grid dot-grid--sparse"></div>
    <div class="relative z-[1] max-w-[896px] mx-auto px-6">
        <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-4">March 4, 2026</p>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">The Launch of the AIRA Command Center</h1>
    </div>
</section>
<section class="py-16 md:py-24 bg-black">
    <div class="max-w-[896px] mx-auto px-6">
        <div class="space-y-5 text-base text-white-secondary leading-relaxed">
            <p>February 27, 2026 marked a defining moment for AIRA Labs. AIRA Unleashed was more than a product launch. it was a bold declaration of our commitment to help build a data-driven, AI-powered nation.</p>
            <p>The launch of the AIRA Command Center represents our vision: empowering communities, institutions, and leaders with intelligent systems that turn data into action. We extend our deepest gratitude to our keynote speaker, Hon. Mayor Leni Robredo, as well as our distinguished guests, local government officials, industry leaders, partners, sponsors, and families who stood with us on this milestone day. Your presence affirmed that the future of AI in the Philippines is collaborative, purposeful, and transformative. This is just the beginning. #AIRAUnleashed #AIRACommandCenter #AI #ArtificialIntelligence #Innovation #NationBuilding</p>
        </div>
        <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-sm font-medium text-white-secondary hover:text-white transition-colors no-underline mt-12">&larr; Back to News &amp; Insights</a>
    </div>
</section>
@endsection
