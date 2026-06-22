@extends('layouts.app')

@section('title', 'AIRA Labs — Intelligence for Mission-Critical Decisions')
@section('description', 'AIRA Labs is the Philippines\' leading artificial intelligence platform, empowering leaders with data and insights for mission-critical decisions.')
@section('keywords', 'AI, artificial intelligence, Philippines, command center, mission-critical, enterprise AI, public sector AI, smart governance')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative flex items-center min-h-screen bg-black overflow-hidden">
    {{-- Hero background video --}}
    <video class="hero-video"
           autoplay muted loop playsinline preload="none"
           poster="{{ asset('images/hero-poster.jpg') }}"
           aria-hidden="true">
        <source src="{{ asset('videos/hero-bg.mp4') }}" type="video/mp4">
    </video>
    {{-- Dark overlay for text readability --}}
    <div class="hero-video-overlay" aria-hidden="true"></div>
    <div class="light-streak" aria-hidden="true"></div>
    <div class="dot-grid dot-grid--sparse"></div>
    <div class="absolute top-[30%] left-0 right-0 h-px bg-white/[0.04] pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-[65%] left-0 right-0 h-px bg-white/[0.03] pointer-events-none" aria-hidden="true"></div>
    {{-- Floating particles --}}
    <div class="float-particle" style="top:15%;left:20%;animation-delay:0s;" aria-hidden="true"></div>
    <div class="float-particle" style="top:25%;left:60%;animation-delay:1.5s;" aria-hidden="true"></div>
    <div class="float-particle" style="top:35%;left:80%;animation-delay:3s;" aria-hidden="true"></div>
    <div class="float-particle" style="top:50%;left:15%;animation-delay:2s;" aria-hidden="true"></div>
    <div class="float-particle" style="top:60%;left:70%;animation-delay:4s;" aria-hidden="true"></div>
    <div class="float-particle" style="top:70%;left:40%;animation-delay:0.5s;" aria-hidden="true"></div>
    <div class="float-particle" style="top:80%;left:55%;animation-delay:2.5s;" aria-hidden="true"></div>
    <div class="float-particle" style="top:10%;left:45%;animation-delay:5s;" aria-hidden="true"></div>

    <div class="relative z-[1] max-w-[1280px] mx-auto px-6 w-full py-32 md:py-40">
        <div class="max-w-[800px]">
            <p class="hero__label text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">The Philippines' Leading AI Platform</p>
            <h1 class="hero__title word-reveal text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold text-white leading-none tracking-tighter mb-8">
                Intelligence for Mission-Critical&nbsp;Decisions
            </h1>
            <p class="hero__subtitle text-base md:text-lg text-white-secondary leading-relaxed mb-10 max-w-xl font-light">
                We are Aira Labs, the Philippines' leading artificial intelligence platform. We empower leaders with the data and insights to make mission-critical decisions for their communities and businesses.
            </p>
            <div class="hero__actions flex flex-col sm:flex-row gap-4">
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center bg-white text-black font-medium text-sm px-8 py-3 no-underline hover:bg-white/90 transition-all duration-200">
                    Request a Demo
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a href="{{ route('solutions') }}" class="inline-flex items-center justify-center border border-white/20 text-white font-medium text-sm px-8 py-3 no-underline hover:bg-white hover:text-black transition-all duration-200">
                    Explore the Platform
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Glass section divider --}}
<div class="glass-divider is-visible max-w-[1280px] mx-auto"></div>

{{-- ===== PIONEERING AI-POWERED GOVERNANCE ===== --}}
<section class="py-24 md:py-32 bg-black border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            <div class="animate-in animate-in--up">
                <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5">Pioneering AI-Powered Governance and Enterprise in the Philippines</p>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">Transforming Complexity into Clarity</h2>
                <p class="text-base text-white-secondary leading-relaxed">
                    Organizations don't have a shortage of information — the real challenge is turning that data into wisdom. Disconnected systems, on-ground complexity, and delayed reporting lead to missed opportunities and critical risks. AIRA Labs was built to solve this.
                </p>
            </div>
            <div class="aspect-square bg-black-alt border border-border overflow-hidden animate-in animate-in--up stagger-2">
                <img src="{{ asset('images/aira-command-center-image.jpg') }}" alt="AIRA Command Center platform dashboard showing real-time data and analytics" class="w-full h-full object-cover" loading="lazy">
            </div>
        </div>
    </div>
</section>

{{-- ===== OUR AI-POWERED PLATFORMS ===== --}}
<section class="py-24 md:py-32 bg-black-alt border-t border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5 animate-in animate-in--up">Our AI-Powered Platforms</p>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up stagger-2">
                Integrated AI for Mission-Critical Operations
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-border">
            @php
            $products = [
                ['image' => 'command-center.jpg', 'title' => 'AIRA Command Center', 'description' => 'A fully integrated AI-powered command center that listens, learns, and acts — converting complex field data into actionable insights through natural language data capture, real-time analytics, and response automation.', 'capabilities' => ['Natural Language Data Capture with IoT Integration', 'Geolocation and Mapping Tools', 'Incident Analysis, Prediction & Recommendation']],
                ['image' => 'vibecheck.jpg', 'title' => 'AIRA VibeCheck', 'description' => 'A revolutionary survey and sentiment analysis platform that delivers instant, granular insights into public and customer opinion through AI-powered conversational surveys and automated trend detection.', 'capabilities' => ['Real-time, Location-Based Sentiment Analysis', 'AI-Powered Conversational Surveys', 'Automated Trend & Anomaly Detection']],
            ];
            @endphp
            @foreach($products as $index => $product)
            <div class="bg-black-alt animate-in animate-in--up stagger-{{ $index + 1 }} card-dark">
                <div class="aspect-[16/9] overflow-hidden">
                    <img src="{{ asset('images/' . $product['image']) }}" alt="{{ $product['title'] }}" class="w-full h-full object-cover" loading="lazy">
                </div>
                <div class="p-8 md:p-10">
                    <h3 class="text-lg font-semibold text-white mb-3 tracking-tight">{{ $product['title'] }}</h3>
                    <p class="text-sm text-white-secondary leading-relaxed mb-5">{{ $product['description'] }}</p>
                    <ul class="space-y-2.5 list-none p-0">
                        @foreach($product['capabilities'] as $cap)
                        <li class="flex items-start gap-2.5 text-sm text-white-secondary">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            {{ $cap }}
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== USE CASES ===== --}}
<section class="py-24 md:py-32 bg-black border-t border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5 animate-in animate-in--up">Use Cases</p>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up stagger-2">
                AI for Every Mission-Critical Task
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-border">
            @php
            $useCases = [
                ['image' => 'ps.jpg', 'title' => 'Public Safety', 'desc' => 'Enhance crime detection, optimize emergency dispatch, and manage disaster response with real-time, predictive intelligence.'],
                ['image' => 's2.jpg', 'title' => 'Smart Governance', 'desc' => 'From barangay operations to national logistics, enable data-driven decisions for sanitation monitoring, public works, and citizen services.'],
                ['image' => 's33.jpg', 'title' => 'Logistics & Supply Chain', 'desc' => 'Automate bookings, optimize delivery routes in real-time, and track every asset in motion to drive operational efficiency.'],
                ['image' => 's4.jpg', 'title' => 'Enterprise Operations', 'desc' => 'Transform field data into actionable insights, understand customer sentiment, and create winning marketing and operational strategies.'],
            ];
            @endphp
            @foreach($useCases as $i => $uc)
            <div class="bg-black animate-in animate-in--up stagger-{{ $i + 1 }} card-dark">
                <div class="aspect-[16/9] overflow-hidden">
                    <img src="{{ asset('images/' . $uc['image']) }}" alt="{{ $uc['title'] }}" class="w-full h-full object-cover" loading="lazy">
                </div>
                <div class="p-8 md:p-10">
                    <h3 class="text-base font-semibold text-white mb-3 tracking-tight">{{ $uc['title'] }}</h3>
                    <p class="text-sm text-white-secondary leading-relaxed">{{ $uc['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== THE AIRA DIFFERENCE ===== --}}
<section class="py-24 md:py-32 bg-black-alt border-t border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5 animate-in animate-in--up">More Than Just a Platform</p>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up stagger-2">
                The AIRA Difference
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-px bg-border">
            @php
            $differences = [
                ['image' => 'ai1.jpg', 'title' => 'Natural Language Data Capture', 'desc' => 'We believe AI must create a positive social and economic impact. Our solutions are built to deliver practical, mission-critical output for both enterprise and government — using natural language that anyone can use.'],
                ['image' => 'ai3.jpg', 'title' => 'Holistic Expertise', 'desc' => 'With over 100 years of combined expertise spanning AI, data science, cybersecurity, and operations, our team provides end-to-end support — from strategy and consulting to training and managed services.'],
                ['image' => 'ai0.jpg', 'title' => 'Designed for the Philippines', 'desc' => 'Our technology is not a one-size-fits-all solution. It is designed specifically to address the unique needs, challenges, and opportunities of Filipino communities and enterprises.'],
            ];
            @endphp
            @foreach($differences as $i => $diff)
            <div class="bg-black-alt animate-in animate-in--up stagger-{{ $i + 1 }} card-dark">
                <div class="aspect-[16/9] overflow-hidden">
                    <img src="{{ asset('images/' . $diff['image']) }}" alt="{{ $diff['title'] }}" class="w-full h-full object-cover" loading="lazy">
                </div>
                <div class="p-8 md:p-10">
                    <h3 class="text-base font-semibold text-white mb-3 tracking-tight">{{ $diff['title'] }}</h3>
                    <p class="text-sm text-white-secondary leading-relaxed">{{ $diff['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== STATISTICS ===== --}}
<section class="py-20 md:py-28 bg-black relative overflow-hidden border-t border-border">
    <div class="dot-grid dot-grid--dense opacity-30"></div>
    {{-- Glass panel overlay for depth --}}
    <div class="absolute inset-x-6 inset-y-0 glass-panel" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);"></div>
    <div class="relative z-[1] max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-10 md:gap-16">
            <x-statistic value="100" target="100" label="Years Combined Expertise" suffix="+" />
            <x-statistic value="5" target="5" label="AI Platform Products" suffix="" />
            <x-statistic value="3" target="3" label="Enterprise Partners" suffix="" />
            <x-statistic value="2" target="2" label="Sectors Served" suffix="" />
        </div>
    </div>
</section>

{{-- ===== CTA BANNER ===== --}}
@include('partials.cta', [
    'headline' => 'Ready to Build a Better Future?',
    'description' => 'See how our AI platforms can transform your organization. Let\'s start a conversation today.',
    'buttonText' => 'Request a Demo',
    'buttonRoute' => 'contact'
])

@endsection
