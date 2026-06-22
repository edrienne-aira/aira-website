@extends('layouts.app')

@section('title', 'AIRA Command Center — AI-Powered Platform for Critical Decisions')
@section('description', 'A fully integrated AI-powered command center that equips governments, enterprises, and communities with real-time data, predictive insights, and intelligent workflows.')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative pt-32 pb-20 md:pt-40 md:pb-28 bg-black overflow-hidden border-b border-border">
    <div class="dot-grid dot-grid--sparse"></div>
    <div class="relative z-[1] max-w-[1280px] mx-auto px-6">
        <p class="hero__label text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">AIRA Command Center</p>
        <h1 class="hero__title text-3xl md:text-4xl lg:text-6xl font-bold text-white tracking-tighter mb-6 max-w-[800px]">
            The AI-Powered Command Center for Critical Decisions
        </h1>
        <p class="hero__subtitle text-base md:text-lg text-white-secondary leading-relaxed max-w-lg font-light">
            Equips governments, enterprises, and communities with real-time data, predictive insights, and intelligent workflows — enabling confident high-stakes decisions.
        </p>
    </div>
</section>

{{-- ===== YOUR UNIFIED OPERATIONS HUB ===== --}}
<section class="py-24 md:py-32 bg-black border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            <div class="animate-in animate-in--up">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">Your Unified Operations Hub</h2>
                <p class="text-base text-white-secondary leading-relaxed mb-5">
                    AIRA is a fully integrated AI-powered command center that listens, learns, and acts. Designed to be the central nervous system for any organization, it converts complex field data into actionable insights through a user-friendly interface that anyone can use.
                </p>
                <p class="text-base text-white-secondary leading-relaxed">
                    From public safety and crime detection to disaster response, healthcare incident analysis, sanitation monitoring, logistics route optimization, asset tracking, and enterprise customer insights — AIRA transforms complexity into clarity when every decision counts.
                </p>
            </div>
            <div class="aspect-[4/3] overflow-hidden border border-border animate-in animate-in--up stagger-2">
                <img src="{{ asset('images/command-center.jpg') }}" alt="AIRA Command Center dashboard" class="w-full h-full object-cover" loading="lazy">
            </div>
        </div>
    </div>
</section>

{{-- ===== FEATURE-RICH PLATFORM ===== --}}
<section class="py-24 md:py-32 bg-black-alt border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up">
                A Feature-Rich Platform for Smarter Operations
            </h2>
        </div>

        @php
        $features = [
            ['icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>', 'title' => 'Impact-Based AI', 'desc' => 'Report incidents or data using natural language, with or without IoT/device integration. Make AI accessible to every member of your organization.'],
            ['icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>', 'title' => 'Geospatial Intelligence', 'desc' => 'Visualize all data, assets, and incidents on a live map for a complete operational picture. Interactive Mapbox-powered mapping with live camera feed visualization and incident geographic plotting.'],
            ['icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>', 'title' => 'Incident Analysis & Prediction', 'desc' => 'AI understands incident patterns, forecasts risks, and provides preventive recommendations. Get ahead of problems before they escalate.'],
            ['icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>', 'title' => 'Data Visualization', 'desc' => 'Transform raw data into easy-to-understand heat maps, charts, and automated reports. Make data-driven decisions with clarity and confidence.'],
            ['icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>', 'title' => 'AIRA Vision Integration', 'desc' => 'Integrate with existing CCTV networks for real-time analysis, facial recognition, and automated alerts. Turn passive surveillance into proactive intelligence.'],
            ['icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M9 12h6"/><path d="M12 9v6"/></svg>', 'title' => 'Dispatching & eBlotter', 'desc' => 'Streamline the dispatch of resources and maintain a centralized, searchable digital blotter. Coordinate field operations with precision.'],
            ['icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>', 'title' => 'Conversational AI Dashboard', 'desc' => 'Use natural language to ask your data questions and get instant insights — in plain English or Filipino. No technical expertise required.'],
        ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-border">
            @foreach($features as $i => $f)
                <div class="bg-black-alt p-8 md:p-10 animate-in animate-in--up stagger-{{ $i + 1 }} {{ $i == 6 ? 'md:col-span-2' : '' }}">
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
<section class="py-24 md:py-32 bg-black border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up">
                Built for Public & Private Sector Leaders
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-border">
            <div class="bg-black p-8 md:p-10 animate-in animate-in--up stagger-1">
                <div class="aspect-[16/9] overflow-hidden mb-6">
                    <img src="{{ asset('images/public.jpg') }}" alt="Public Sector — AIRA for LGUs and government" class="w-full h-full object-cover" loading="lazy">
                </div>
                <h3 class="text-lg font-semibold text-white mb-3 tracking-tight">Public Sector</h3>
                <p class="text-sm text-white-secondary leading-relaxed">Empowers LGUs with a mission-critical tool for public safety, emergency response, and smart city operations.</p>
            </div>
            <div class="bg-black p-8 md:p-10 animate-in animate-in--up stagger-2">
                <div class="aspect-[16/9] overflow-hidden mb-6">
                    <img src="{{ asset('images/private.jpg') }}" alt="Enterprise — AIRA for business operations" class="w-full h-full object-cover" loading="lazy">
                </div>
                <h3 class="text-lg font-semibold text-white mb-3 tracking-tight">Enterprise</h3>
                <p class="text-sm text-white-secondary leading-relaxed">Manage complex logistics, automate on-ground data collection, and unlock operational efficiencies across your entire organization.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
@include('partials.cta', [
    'headline' => 'See the Command Center in Action',
    'description' => 'A live demo is the best way to see how our platform can be customized for your organization\'s unique, mission-critical needs.',
    'buttonText' => 'Request a Demo',
    'buttonRoute' => 'contact'
])

@endsection
