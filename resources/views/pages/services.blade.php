@extends('layouts.app')

@section('title', 'Services — AIRA Labs')
@section('description', 'End-to-end AI services from AIRA Labs: AI consulting, cybersecurity, training, and managed enumerator services for government and enterprise.')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative pt-32 pb-20 md:pt-40 md:pb-28 bg-black overflow-hidden border-b border-border">
    <div class="dot-grid dot-grid--sparse"></div>
    <div class="relative z-[1] max-w-[1280px] mx-auto px-6">
        <p class="hero__label text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">Services</p>
        <h1 class="hero__title text-3xl md:text-4xl lg:text-6xl font-bold text-white tracking-tighter mb-6 max-w-[700px]">
            Your End-to-End AI Partner
        </h1>
        <p class="hero__subtitle text-base md:text-lg text-white-secondary leading-relaxed max-w-lg font-light">
            Technology is only one piece of the puzzle. Our team offers both strategic direction and technical know-how to guarantee client success from the outset.
        </p>
    </div>
</section>

{{-- ===== SERVICES ===== --}}
<section class="py-24 md:py-32 bg-black">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5 animate-in animate-in--up">Our Services</p>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up stagger-2">
                Holistic Support for Your AI Journey
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-border">
            @php
                $services = [
                    [
                        'icon' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>',
                        'title' => 'AI & Data Science Consulting',
                        'description' => 'We collaborate with your organization to develop strategies for employing AI and data science to achieve mission-critical outcomes. Our team helps you leverage large datasets, identify high-impact opportunities, and build a compelling roadmap for AI adoption.',
                    ],
                    [
                        'icon' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
                        'title' => 'Cybersecurity',
                        'description' => 'Data protection remains essential in the evolving AI landscape. We deliver world-class cybersecurity consulting and systems aligned with your AI goals to keep your data safe — ensuring compliance with Philippine data privacy regulations.',
                    ],
                    [
                        'icon' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 3 6 6 6 6s6-3 6-6v-5"/></svg>',
                        'title' => 'AI Training & Education',
                        'description' => 'We offer AI and data science training to government entities, corporations, and academic institutions — building capacity for the next generation of data-literate leaders across the Philippines.',
                    ],
                    [
                        'icon' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M15 3.13a4 4 0 0 1 0 7.75"/></svg>',
                        'title' => 'Managed Enumerator Services',
                        'description' => 'For clients needing in-person data gathering, we supply trained enumerators equipped with physical tools. These enumerators use the AIRA QuickPulse platform to collect real-world feedback efficiently and accurately.',
                    ],
                ];
            @endphp
            @foreach($services as $i => $svc)
                <div class="bg-black p-8 md:p-10 animate-in animate-in--up stagger-{{ $i + 1 }} card-dark">
                    <div class="flex items-center justify-center w-12 h-12 border border-border mb-6 text-white-tertiary">
                        {!! $svc['icon'] !!}
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-3 tracking-tight">{{ $svc['title'] }}</h3>
                    <p class="text-sm text-white-secondary leading-relaxed">{{ $svc['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('partials.cta', ['headline' => 'Partner with AI Experts', 'description' => 'Let our team become an extension of yours. Reach out to discuss consulting, training, and support services tailored to your organization.', 'buttonText' => 'Request a Demo', 'buttonRoute' => 'contact'])

@endsection
