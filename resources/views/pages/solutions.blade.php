@extends('layouts.app')

@section('title', 'AI Platform — AIRA Labs')
@section('description', 'Explore the AIRA Labs platform: Command Center, VibeCheck, Vision, Forge, and Case Management — AI-powered tools for mission-critical operations.')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative pt-32 pb-20 md:pt-40 md:pb-28 bg-black overflow-hidden border-b border-border">
    <div class="dot-grid dot-grid--sparse"></div>
    <div class="relative z-[1] max-w-[1280px] mx-auto px-6">
        <p class="hero__label text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">Platform</p>
        <h1 class="hero__title text-3xl md:text-4xl lg:text-6xl font-bold text-white tracking-tighter mb-6 max-w-[700px]">
            AI-Powered Platforms for Mission-Critical Operations
        </h1>
        <p class="hero__subtitle text-base md:text-lg text-white-secondary leading-relaxed max-w-lg font-light">
            Fully integrated tools designed to listen, learn, and act — converting complex field data into actionable insights for government and enterprise.
        </p>
    </div>
</section>

{{-- ===== AIRA COMMAND CENTER ===== --}}
<section id="command-center" class="py-24 md:py-32 bg-black border-b border-border scroll-mt-20">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            <div class="animate-in animate-in--up">
                <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5">AIRA Command Center</p>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">The AI-Powered Command Center for Critical Decisions</h2>
                <p class="text-base text-white-secondary leading-relaxed mb-6">
                    Equips governments, enterprises, and communities with real-time data, predictive insights, and intelligent workflows — enabling confident high-stakes decisions.
                </p>
                <ul class="space-y-3 list-none p-0">
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Natural Language Data Capture with IoT Integration
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Geospatial Intelligence — live map visualization of all data, assets, and incidents
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Incident Analysis, Prediction & Preventive Recommendations
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Dispatching & Digital Blotter — centralized, searchable records
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Conversational AI Dashboard — ask your data questions in plain English or Filipino
                    </li>
                </ul>
            </div>
            <div class="aspect-[4/3] overflow-hidden border border-border animate-in animate-in--up stagger-2">
                <img src="{{ asset('images/command-center.jpg') }}" alt="AIRA Command Center dashboard" class="w-full h-full object-cover" loading="lazy">
            </div>
        </div>
    </div>
</section>

{{-- ===== AIRA VIBECHECK ===== --}}
<section id="vibecheck" class="py-24 md:py-32 bg-black-alt border-b border-border scroll-mt-20">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            <div class="order-2 lg:order-1 aspect-[4/3] overflow-hidden border border-border animate-in animate-in--up">
                <img src="{{ asset('images/vibecheck.jpg') }}" alt="AIRA VibeCheck — AI-powered survey and sentiment analysis" class="w-full h-full object-cover" loading="lazy">
            </div>
            <div class="order-1 lg:order-2 animate-in animate-in--up stagger-2">
                <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5">AIRA VibeCheck</p>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">Feel the Pulse of Your Community, in Real Time</h2>
                <p class="text-base text-white-secondary leading-relaxed mb-6">
                    An AI-driven survey and sentiment analysis platform delivering instant, granular insights into public and customer opinion — at an average cost as low as $0.03 per respondent.
                </p>
                <ul class="space-y-3 list-none p-0">
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Real-time, Location-Based Sentiment — down to barangay or venue level
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        AI-Powered Conversational Surveys — respondents use their own words
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Automated Trend & Anomaly Detection — flags unusual sentiment spikes
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Multi-Channel Collection — QR codes, SMS, app, and social media
                    </li>
                </ul>
                <div class="flex flex-wrap gap-2 mt-6">
                    <span class="text-xs font-medium px-3 py-1.5 bg-black border border-border text-white-tertiary">Brands & Retail</span>
                    <span class="text-xs font-medium px-3 py-1.5 bg-black border border-border text-white-tertiary">Market Research</span>
                    <span class="text-xs font-medium px-3 py-1.5 bg-black border border-border text-white-tertiary">Local Government</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== AIRA VISION ===== --}}
<section id="vision" class="py-24 md:py-32 bg-black border-b border-border scroll-mt-20">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            <div class="animate-in animate-in--up">
                <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5">AIRA Vision</p>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">Law Enforcement-Grade AI Surveillance</h2>
                <p class="text-base text-white-secondary leading-relaxed mb-6">
                    Advanced Intelligence Response & Analysis System — merging AI with real-time command and control for law enforcement, security agencies, and critical infrastructure protection. 6–12 month ROI guarantee.
                </p>
                <ul class="space-y-3 list-none p-0">
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        License Plate Recognition — Philippine plate patterns, real-time watchlist
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Facial Recognition — 128-dimensional embeddings, multi-camera tracking
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Behavioral Analysis — loitering, fighting detection, crowd density tiers
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Audio Detection — gunshots, screams, alarms; 80+ object classes via YOLOv8
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        90% reduction in false positives; SOC 2 Type II compliant
                    </li>
                </ul>
                <div class="flex flex-wrap gap-2 mt-6">
                    <span class="text-xs font-medium px-3 py-1.5 bg-black-alt border border-border text-white-tertiary">Law Enforcement</span>
                    <span class="text-xs font-medium px-3 py-1.5 bg-black-alt border border-border text-white-tertiary">Security Operations</span>
                    <span class="text-xs font-medium px-3 py-1.5 bg-black-alt border border-border text-white-tertiary">Critical Infrastructure</span>
                    <span class="text-xs font-medium px-3 py-1.5 bg-black-alt border border-border text-white-tertiary">Smart Cities</span>
                </div>
            </div>
            <div class="aspect-[4/3] overflow-hidden border border-border animate-in animate-in--up stagger-2">
                <img src="{{ asset('images/aira-cc.jpg') }}" alt="AIRA Vision — AI-powered surveillance and analysis" class="w-full h-full object-cover" loading="lazy">
            </div>
        </div>
    </div>
</section>

{{-- ===== AIRA FORGE ===== --}}
<section id="forge" class="py-24 md:py-32 bg-black-alt border-b border-border scroll-mt-20">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            <div class="order-2 lg:order-1 aspect-[4/3] bg-black border border-border flex items-center justify-center animate-in animate-in--up">
                <div class="dot-grid dot-grid--dense w-full h-full"></div>
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="absolute text-white/10"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
            </div>
            <div class="order-1 lg:order-2 animate-in animate-in--up stagger-2">
                <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5">AIRA Forge</p>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">Build Custom AI Solutions for Your Organization</h2>
                <p class="text-base text-white-secondary leading-relaxed mb-6">
                    AIRA Forge enables organizations to build and deploy bespoke AI solutions tailored to specific requirements — from data pipelines to production-ready models and applications.
                </p>
                <ul class="space-y-3 list-none p-0">
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Custom Solution Development — built from the ground up for your needs
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Rapid Prototyping & Deployment — from concept to production fast
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Enterprise System Integration — connect with your existing infrastructure
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Production-Grade MLOps — monitoring, scaling, and continuous improvement
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- ===== AIRA CASE & COMPLAINTS MANAGEMENT ===== --}}
<section id="case-management" class="py-24 md:py-32 bg-black border-b border-border scroll-mt-20">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            <div class="animate-in animate-in--up">
                <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5">AIRA Case & Complaints Management</p>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">The Future of Case Management</h2>
                <p class="text-base text-white-secondary leading-relaxed mb-6">
                    A comprehensive digital transformation platform for regulatory bodies and enforcement agencies. Intelligent. Secure. Efficient. Hybrid-cloud architecture with cloud AI processing and on-premise evidence vault.
                </p>
                <ul class="space-y-3 list-none p-0">
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        DocuBrain Intelligent Intake — auto-classifies cases, validates completeness
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Adaptive Workflow Automation — intelligent triage, algorithmic officer assignment
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Proactive Deadline Watchdog — statutory deadline tracking with escalating alerts
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Citizen Engagement Portal — guided filing, 24/7 AI assistant, real-time status tracking
                    </li>
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-white-tertiary"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        AES-256 encryption, RBAC, immutable audit trails — bank-grade security
                    </li>
                </ul>
            </div>
            <div class="aspect-[4/3] bg-black-alt border border-border flex items-center justify-center animate-in animate-in--up stagger-2">
                <div class="dot-grid dot-grid--dense w-full h-full"></div>
                <div class="absolute text-center">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="text-white/10 mx-auto mb-2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <span class="text-xs text-white-tertiary">Hybrid-Cloud Architecture</span>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.cta', ['headline' => 'See the Platform in Action', 'description' => 'A live demo is the best way to see how AIRA can be customized for your organization\'s unique, mission-critical needs.', 'buttonText' => 'Request a Demo', 'buttonRoute' => 'contact'])

@endsection
