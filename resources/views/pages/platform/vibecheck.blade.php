@extends('layouts.app')

@section('title', 'AIRA VibeCheck — Real-Time AI Survey & Sentiment Analysis')
@section('description', 'AI-driven survey and sentiment analysis delivering instant, granular insights at an average cost as low as $0.03 per respondent.')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative pt-32 pb-20 md:pt-40 md:pb-28 bg-black overflow-hidden border-b border-border">
    <div class="dot-grid dot-grid--sparse"></div>
    <div class="relative z-[1] max-w-[1280px] mx-auto px-6">
        <p class="hero__label text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">AIRA VibeCheck</p>
        <h1 class="hero__title text-3xl md:text-4xl lg:text-6xl font-bold text-white tracking-tighter mb-6 max-w-[800px]">
            Feel the Pulse of Your Community or Customers, in Real Time
        </h1>
        <p class="hero__subtitle text-base md:text-lg text-white-secondary leading-relaxed max-w-lg font-light">
            A revolutionary survey and sentiment analysis platform that leverages AI to provide instant, granular insights into public and customer opinion.
        </p>
    </div>
</section>

{{-- ===== THE CHALLENGE ===== --}}
<section class="py-24 md:py-32 bg-black border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            <div class="animate-in animate-in--up">
                <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5">The Challenge</p>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">Stop Guessing. Start Knowing.</h2>
                <p class="text-base text-white-secondary leading-relaxed">
                    Traditional survey methods are slow, expensive, and often generalized. By the time you get the results, the sentiment may have already changed. AIRA VibeCheck delivers a dynamic, localized understanding of sentiment, allowing for agile and informed decision-making.
                </p>
            </div>
            <div class="aspect-[4/3] overflow-hidden border border-border animate-in animate-in--up stagger-2">
                <img src="{{ asset('images/vibecheck-dashboard.jpg') }}" alt="AIRA VibeCheck — real-time sentiment dashboard" class="w-full h-full object-contain bg-black-alt" loading="lazy">
            </div>
        </div>
    </div>
</section>

{{-- ===== SCALE & AFFORDABILITY ===== --}}
<section class="py-20 md:py-28 bg-black-alt border-b border-border">
    <div class="max-w-[896px] mx-auto px-6 text-center">
        <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5 animate-in animate-in--up">Unprecedented Scale</p>
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-8 animate-in animate-in--up stagger-2">
            Insights at Unprecedented Scale & Affordability
        </h2>
        <p class="text-base md:text-lg text-white-secondary leading-relaxed max-w-2xl mx-auto mb-10 animate-in animate-in--up stagger-3">
            By leveraging technology to automate distribution and analysis, we have driven the cost of research down. We can conduct large-scale surveys for an average cost as low as <span class="text-white font-semibold">$0.03 per respondent</span>, allowing you to affordably listen to everyone, not just a small sample.
        </p>
        <div class="inline-block border border-border px-8 py-5 animate-in animate-in--up stagger-4">
            <span class="text-4xl md:text-5xl font-light text-white tracking-tighter">$0.03</span>
            <span class="block text-xs text-white-tertiary mt-1">average cost per respondent</span>
        </div>
    </div>
</section>

{{-- ===== FEATURES ===== --}}
<section class="py-24 md:py-32 bg-black border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up">
                Capture Real-time, Actionable Insights
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-border">
            @php
            $features = [
            ['icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
            </svg>', 'title' => 'Natural Language Feedback', 'desc' => 'Enable respondents to provide feedback naturally, using their own words, through AI-powered conversational surveys.'],
            ['icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                <circle cx="12" cy="10" r="3" />
            </svg>', 'title' => 'Real-time, Location-Based Sentiment', 'desc' => 'Get instant insights into what people are feeling and where they are feeling it, down to specific barangays or venues.'],
            ['icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
            </svg>', 'title' => 'Automated Trend & Anomaly Detection', 'desc' => 'Our AI monitors sentiment trends and automatically flags unusual spikes — positive or negative — that require immediate attention.'],
            ['icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="18" x="3" y="3" rx="2" />
                <path d="M9 12h6" />
                <path d="M12 9v6" />
            </svg>', 'title' => 'Flexible Data Collection', 'desc' => 'Supports diverse input methods: QR code surveys, SMS links, direct app input, and integration with public social media.'],
            ['icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>', 'title' => 'Hyper-Targeted Feedback', 'desc' => 'Design and deploy surveys to precise demographics or geographic areas, ensuring highly relevant and impactful data collection.'],
            ];
            @endphp
            @foreach($features as $i => $f)
            <div class="bg-black p-8 md:p-10 animate-in animate-in--up stagger-{{ $i + 1 }} {{ $i == 4 ? 'md:col-span-2' : '' }}">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    {!! $f['icon'] !!}
                </div>
                <h3 class="text-base font-semibold text-white mb-3 tracking-tight">{{ $f['title'] }}</h3>
                <p class="text-sm text-white-secondary leading-relaxed">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== WHO IS IT FOR ===== --}}
<section class="py-24 md:py-32 bg-black-alt border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5">Who Is It Built For?</p>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up">
                Built for Agile Decision-Makers
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-px bg-border">
            <div class="bg-black-alt animate-in animate-in--up stagger-1">
                <div class="aspect-[16/10] overflow-hidden">
                    <img src="{{ asset('images/brand.jpg') }}" alt="Brands — customer sentiment at the point of experience" class="w-full h-full object-cover" loading="lazy">
                </div>
                <div class="p-8">
                    <h3 class="text-base font-semibold text-white mb-3 tracking-tight">Brands (Retail, F&amp;B)</h3>
                    <p class="text-sm text-white-secondary leading-relaxed">Understand customer sentiment at the point of experience. Get real-time feedback on product launches or service quality.</p>
                </div>
            </div>
            <div class="bg-black-alt animate-in animate-in--up stagger-2">
                <div class="aspect-[16/10] overflow-hidden">
                    <img src="{{ asset('images/market-research.jpg') }}" alt="Market Research — AI-driven survey services" class="w-full h-full object-cover" loading="lazy">
                </div>
                <div class="p-8">
                    <h3 class="text-base font-semibold text-white mb-3 tracking-tight">Market Research</h3>
                    <p class="text-sm text-white-secondary leading-relaxed">Offer cutting-edge, cost-effective, and hyper-targeted survey services to your clients with AI-driven analysis.</p>
                </div>
            </div>
            <div class="bg-black-alt animate-in animate-in--up stagger-3">
                <div class="aspect-[16/10] overflow-hidden">
                    <img src="{{ asset('images/public-service.jpg') }}" alt="Local Government Units — real-time citizen feedback" class="w-full h-full object-cover" loading="lazy">
                </div>
                <div class="p-8">
                    <h3 class="text-base font-semibold text-white mb-3 tracking-tight">Local Government Units (LGUs)</h3>
                    <p class="text-sm text-white-secondary leading-relaxed">Gather highly specific, real-time feedback on local projects, public services, or new ordinances — down to the barangay level.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.cta', [
'headline' => 'Get Instant Insights Now',
'description' => 'Transform your feedback process with AIRA VibeCheck. Connect with us for a personalized consultation and demo.',
'buttonText' => 'Request a Demo',
'buttonRoute' => 'contact'
])

@endsection