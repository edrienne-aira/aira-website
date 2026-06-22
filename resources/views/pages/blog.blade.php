@extends('layouts.app')

@section('title', 'News & Insights — AIRA Labs')
@section('description', 'Stay ahead with the future of intelligence. Real-time updates, important notices, and featured stories from AIRA Labs.')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative pt-32 pb-20 md:pt-40 md:pb-28 bg-black overflow-hidden border-b border-border">
    <div class="dot-grid dot-grid--sparse"></div>
    <div class="relative z-[1] max-w-[1280px] mx-auto px-6">
        <p class="hero__label text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">News & Insights</p>
        <h1 class="hero__title text-3xl md:text-4xl lg:text-6xl font-bold text-white tracking-tighter mb-6 max-w-[700px]">
            Stay Ahead With the Future of Intelligence
        </h1>
        <p class="hero__subtitle text-base md:text-lg text-white-secondary leading-relaxed max-w-lg font-light">
            Get real-time updates, important notices, and featured stories right here on our official website.
        </p>
    </div>
</section>

{{-- ===== ARTICLES GRID ===== --}}
<section class="py-24 md:py-32 bg-black">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-px bg-border">
            @php
            $articles = [
                ['route' => 'article.pldt-enterprise', 'image' => 'article-pldt-1.jpg', 'title' => 'PLDT Enterprise supported the recent official launch of the AIRA Command Center', 'date' => 'March 7, 2026', 'excerpt' => 'As part of its continued commitment to empowering startups and homegrown innovators, PLDT Enterprise supported the recent official launch of the AIRA Command Center.'],
                ['route' => 'article.naga-city', 'image' => 'article-naga-1.webp', 'title' => 'AIRA LABS, the startup whose AI software powers part of Naga City\'s digital operations', 'date' => 'March 7, 2026', 'excerpt' => 'With its AI Command Center now live in Naga, AIRA LABS is pitching a future where local governments harness artificial intelligence for smarter operations.'],
                ['route' => 'article.aira-launch', 'image' => 'command-center.jpg', 'title' => 'The launch of the AIRA Command Center', 'date' => 'March 4, 2026', 'excerpt' => 'February 27, 2026 marked a defining moment for AIRA Labs. AIRA Unleashed was more than a product launch — it was a bold declaration of our mission.'],
                ['route' => 'article.decision-intelligence', 'image' => 'article-77054.webp', 'title' => 'AIRA Labs sets a new standard for AI-Driven Decision Intelligence', 'date' => 'February 9, 2026', 'excerpt' => 'As 2026 marks the arrival of mission-critical AI in Southeast Asia, AIRA Labs has positioned itself at the forefront of this transformation.'],
                ['route' => 'article.ai-company-watch', 'image' => 'article-blog-4-1.png', 'title' => 'AI company to watch in 2026: Aira Labs launches advanced command center platform', 'date' => 'February 9, 2026', 'excerpt' => 'MANILA, Philippines — As artificial intelligence moves from experimentation to mission-critical infrastructure, AIRA Labs is rapidly positioning itself as a key player.'],
                ['route' => 'article.next-gen-cc', 'image' => 'article-77053.webp', 'title' => 'AIRA Labs to unveil next-generation command center', 'date' => 'February 9, 2026', 'excerpt' => 'Even ahead of its official launch, the AIRA Command Center is emerging as a transformative platform for government and enterprise operations.'],
                ['route' => 'article.intelligent-cities', 'image' => 'article-intelligent-cities.jpg', 'title' => 'Turning Command Centers into Intelligent Cities', 'date' => 'January 21, 2026', 'excerpt' => 'AIRA Command Center is designed to upgrade existing command centers into AI-powered intelligence hubs without requiring institutions to replace their current infrastructure.'],
                ['route' => 'article.natural-language', 'image' => 'article-natural-language.jpg', 'title' => 'AI That Understands Natural Language — and Takes Action', 'date' => 'January 21, 2026', 'excerpt' => 'With AIRA Command Center, leaders can ask natural language questions and get instant, actionable insights from complex datasets.'],
                ['route' => 'article.new-kind-platform', 'image' => 'article-new-kind-platform.jpg', 'title' => 'A New Kind of AI Platform: From Data to Decisions in Real Time', 'date' => 'January 21, 2026', 'excerpt' => 'Modern governments and enterprises face a growing problem: too much data, too little clarity, and decisions that must be made faster than ever.'],
                ['route' => 'article.early-momentum', 'image' => 'article-blog-4-2.png', 'title' => 'Early Momentum: From Interest to Adoption', 'date' => 'January 21, 2026', 'excerpt' => 'Even ahead of its official launch, AIRA Command Center is already generating significant traction across government agencies, LGUs, and enterprises.'],
                ['route' => 'article.emerges-2026', 'image' => 'article-emerges-2026.jpg', 'title' => 'AIRA Labs Emerges as the AI Company to Watch in 2026', 'date' => 'January 21, 2026', 'excerpt' => 'Manila, Philippines – As artificial intelligence moves from experimentation to mission-critical deployment, AIRA Labs is emerging as a standout player.'],
                ['route' => 'article.asimovs-principles', 'image' => 'ai1.jpg', 'title' => 'Asimov\'s Principles and the Future of Philippine Governance', 'date' => 'December 30, 2025', 'excerpt' => 'Isaac Asimov\'s stories were never just about robots or space — they were about the ethical use of technology to serve humanity.'],
                ['route' => 'article.beyond-smart-cities', 'image' => 'article-beyond-smart-cities.jpg', 'title' => 'Beyond Smart Cities: We\'re building Hyper-Intelligent Communities', 'date' => 'November 30, 2025', 'excerpt' => 'From Pilot to Pioneer: AIRA Labs is Proud to Power Naga City\'s Hyper Intelligent Future. At AIRA Labs, we believe AI must deliver measurable social impact.'],
            ];
            @endphp
            @foreach($articles as $i => $article)
                <a href="{{ route($article['route']) }}" class="bg-black p-0 animate-in animate-in--up stagger-{{ $i + 1 }} card-dark no-underline group block">
                    <div class="aspect-[16/10] bg-black-alt overflow-hidden">
                        <img src="{{ asset('images/' . $article['image']) }}"
                             alt="{{ $article['title'] }}"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                             loading="lazy">
                    </div>
                    <div class="p-6 md:p-8">
                        <span class="text-[11px] font-medium tracking-widest uppercase text-white-tertiary mb-3 block">{{ $article['date'] }}</span>
                        <h3 class="text-base font-semibold text-white mb-2 tracking-tight leading-snug group-hover:text-white-secondary transition-colors">{{ $article['title'] }}</h3>
                        <p class="text-sm text-white-secondary leading-relaxed">{{ $article['excerpt'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== NEWSLETTER ===== --}}
<section class="py-24 md:py-32 bg-black-alt border-t border-border">
    <div class="max-w-[600px] mx-auto px-6 text-center">
        <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5 animate-in animate-in--up">Stay Informed</p>
        <h2 class="text-3xl md:text-4xl font-bold text-white tracking-tighter mb-4 animate-in animate-in--up stagger-2">Subscribe for Our Latest Updates</h2>
        <p class="text-sm text-white-secondary leading-relaxed mb-8 animate-in animate-in--up stagger-3">News, insights, and perspectives on AI in the Philippines — delivered to your inbox.</p>
        <form class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto animate-in animate-in--up stagger-4" onsubmit="event.preventDefault(); this.querySelector('input')?.value && alert('Thank you for subscribing!'); this.reset();">
            <input type="email" placeholder="Your email address" required class="flex-1 px-5 py-3 bg-black border border-border text-white text-sm placeholder:text-white-tertiary focus:border-white/30 focus:outline-none transition">
            <button type="submit" class="bg-white text-black font-medium text-sm px-6 py-3 hover:bg-white/90 transition-colors whitespace-nowrap">Subscribe</button>
        </form>
    </div>
</section>

@include('partials.cta', ['headline' => 'Stay Connected with AIRA Labs', 'description' => 'Follow our journey as we bring mission-critical AI to communities and enterprises across the Philippines.', 'buttonText' => 'Request a Demo', 'buttonRoute' => 'contact'])

@endsection
