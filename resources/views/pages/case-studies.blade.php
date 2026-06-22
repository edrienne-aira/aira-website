@extends('layouts.app')

@section('title', 'Case Studies — AIRA Labs')
@section('description', 'Explore AIRA Labs case studies: public safety with PLDT Enterprise, smart governance in Quezon City, and logistics optimization for enterprise.')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative pt-32 pb-20 md:pt-40 md:pb-28 bg-black overflow-hidden border-b border-border">
    <div class="dot-grid dot-grid--sparse"></div>
    <div class="relative z-[1] max-w-[1280px] mx-auto px-6">
        <p class="hero__label text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">Case Studies</p>
        <h1 class="hero__title text-3xl md:text-4xl lg:text-6xl font-bold text-white tracking-tighter mb-6 max-w-[700px]">
            Proven Impact Across the Philippines
        </h1>
        <p class="hero__subtitle text-base md:text-lg text-white-secondary leading-relaxed max-w-lg font-light">
            Real stories of AI transformation — from smart governance in Quezon City to public safety with PLDT Enterprise.
        </p>
    </div>
</section>

{{-- ===== CASE STUDIES ===== --}}
<section class="py-24 md:py-32 bg-black">
    <div class="max-w-[1280px] mx-auto px-6">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-px bg-border">
            @php
            $caseStudies = [
            [
            'client' => 'PLDT Enterprise',
            'category' => 'public-sector',
            'image' => 'private.jpg',
            'title' => 'Powering Public Safety Across the Philippines',
            'challenge' => 'PLDT needed a scalable AI platform for LGU and enterprise clients focused on public safety and smart cities.',
            'solution' => 'A strategic partnership embedding AIRA\'s platform with PLDT\'s infrastructure to deliver AI-powered governance and public safety tools.',
            'result' => 'A nationwide partnership enabling LGUs and enterprises to access AI tools for public safety, emergency response, and smart city operations.',
            ],
            [
            'client' => 'Quezon City LGU',
            'category' => 'governance',
            'image' => 'qcpd.jpg',
            'title' => 'Smart Barangay Governance in the Philippines\' Largest City',
            'challenge' => 'Managing a large urban district — Barangay UP Village & District 4 — with complex needs around public works, sanitation, and safety.',
            'solution' => 'Pilot deployment of the AIRA Command Center using natural language data capture for incident reporting and citizen feedback collection.',
            'result' => 'Faster response times, better inter-departmental coordination, and data-driven insights for urban planning and resource allocation.',
            ],
            [
            'client' => 'Enterprise',
            'category' => 'enterprise',
            'image' => 'logistics.jpg',
            'title' => 'AI-Powered Logistics & Supply Chain Optimization',
            'challenge' => 'High fuel costs, traffic-related delivery delays, and no real-time fleet visibility were cutting into margins and customer satisfaction.',
            'solution' => 'Deployment of AIRA\'s logistics module with intelligent route optimization, real-time GPS tracking, and automated dispatch coordination.',
            'result' => 'Significant reduction in fuel and labor costs, shorter delivery times, and increased daily delivery capacity across the fleet.',
            ],
            ];
            @endphp
            @foreach($caseStudies as $i => $cs)
            <div class="card-dark bg-black-alt p-6 md:p-8 animate-in animate-in--up stagger-{{ $i + 1 }}" data-category="{{ $cs['category'] }}">
                <div class="relative aspect-[16/9] bg-black overflow-hidden mb-6">
                    <img src="{{ asset('images/' . $cs['image']) }}" alt="{{ $cs['client'] }} — {{ $cs['title'] }}" class="w-full h-full object-cover" loading="lazy">
                </div>
                <span class="text-[11px] font-medium tracking-widest uppercase text-white-tertiary mb-3 block">{{ $cs['client'] }}</span>
                <h3 class="text-base font-semibold text-white mb-2 tracking-tight">{{ $cs['title'] }}</h3>

                <div class="space-y-4 mt-4 mb-5">
                    <div>
                        <p class="text-[11px] font-medium tracking-widest uppercase text-white-tertiary mb-1">Challenge</p>
                        <p class="text-sm text-white-secondary leading-relaxed">{{ $cs['challenge'] }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-medium tracking-widest uppercase text-white-tertiary mb-1">Solution</p>
                        <p class="text-sm text-white-secondary leading-relaxed">{{ $cs['solution'] }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-medium tracking-widest uppercase text-white-tertiary mb-1">Result</p>
                        <p class="text-sm text-white leading-relaxed font-medium">{{ $cs['result'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@include('partials.cta', ['headline' => 'Ready to Be Our Next Success Story?', 'description' => 'Let\'s discuss how AIRA Labs can deliver transformative results for your organization or community.', 'buttonText' => 'Request a Demo', 'buttonRoute' => 'contact'])

@endsection