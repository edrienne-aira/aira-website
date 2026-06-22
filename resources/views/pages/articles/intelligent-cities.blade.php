@extends('layouts.app')
@section('title', 'Turning Command Centers into Intelligent Cities — AIRA Labs')
@section('content')
<section class="relative pt-32 pb-20 md:pt-40 md:pb-24 bg-black overflow-hidden border-b border-border"><div class="dot-grid dot-grid--sparse"></div><div class="relative z-[1] max-w-[896px] mx-auto px-6"><p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-4">January 21, 2026</p><h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">Turning Command Centers into Intelligent Cities</h1></div></section>
<section class="py-16 md:py-24 bg-black"><div class="max-w-[896px] mx-auto px-6"><div class="space-y-5 text-base text-white-secondary leading-relaxed">
<div class="border border-border overflow-hidden"><img src="{{ asset('images/article-intelligent-cities.jpg') }}" alt="AIRA Command Center" class="w-full h-auto" loading="lazy"></div>
<p>AIRA Command Center is designed to upgrade existing command centers into AI-powered intelligence hubs without requiring institutions to replace their current infrastructure.</p>
<p>Through a single platform, AIRA securely integrates:</p>
<ul class="list-disc pl-6 space-y-2">
<li>Citizen reporting tools or smart city interfaces</li>
<li>Existing command center facilities</li>
<li>IoT devices, sensors, CCTV, and legacy government systems</li>
<li>Environmental, mobility, infrastructure, and public safety data</li>
<li>Long-range wide-area networks (LORAWAN) that continue operating even during disasters or connectivity disruptions</li>
</ul>
<p>This architecture allows LGUs and enterprises to rapidly evolve into AI-enabled hyper intelligent cities and organizations, capable of maintaining situational awareness and coordination even in crisis conditions when traditional systems fail.</p>
<p>AIRA Labs is pursuing a clear strategy: to modernize institutions city by city, organization by organization, compressing years of digital transformation into months.</p>
</div><a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-sm font-medium text-white-secondary hover:text-white transition-colors no-underline mt-12">&larr; Back to News &amp; Insights</a></div></section>
@endsection
