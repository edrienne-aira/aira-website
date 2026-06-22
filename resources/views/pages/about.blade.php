@extends('layouts.app')

@section('title', 'About AIRA Labs — Our Mission & Impact')
@section('description', 'AIRA Labs is an impact-based AI company building smarter, data-driven solutions for enterprise and government in the Philippines.')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative pt-32 pb-20 md:pt-40 md:pb-28 bg-black overflow-hidden border-b border-border">
    <div class="dot-grid dot-grid--sparse"></div>
    <div class="relative z-[1] max-w-[1280px] mx-auto px-6">
        <p class="hero__label text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">About Us</p>
        <h1 class="hero__title text-3xl md:text-4xl lg:text-6xl font-bold text-white tracking-tighter mb-6 max-w-[700px]">
            We Are an Impact-Based AI Company
        </h1>
        <p class="hero__subtitle text-base md:text-lg text-white-secondary leading-relaxed max-w-lg font-light">
            Building smarter, data-driven AI solutions for enterprise and government — designed specifically for the unique needs of the Philippines.
        </p>
    </div>
</section>

{{-- ===== WHY AIRA LABS? ===== --}}
<section class="py-24 md:py-32 bg-black border-b border-border">
    <div class="max-w-[896px] mx-auto px-6 text-center">
        <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5 animate-in animate-in--up">Why AIRA Labs?</p>
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-8 animate-in animate-in--up stagger-2">Driven by the Belief That AI Can Transform Communities</h2>
        <p class="text-base md:text-lg text-white-secondary leading-relaxed max-w-2xl mx-auto animate-in animate-in--up stagger-3">
            AIRA Labs isn't just a tech company — we're a team of innovators driven by the belief that AI can transform communities and organizations for the better. We build technology that serves people, not the other way around.
        </p>
    </div>
</section>

{{-- ===== OUR MISSION ===== --}}
<section class="py-24 md:py-32 bg-black-alt border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            <div class="animate-in animate-in--up">
                <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5">Our Mission</p>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-8">Building the Future, Powered by AI</h2>
                <p class="text-base text-white-secondary leading-relaxed mb-5">
                    We strongly believe that AI and big data play a big role in the future of any industry — and each implementation carries a responsibility of social and economic impact. At AIRA, we build smarter, data-driven AI solutions to create practical impact and deliver mission-critical output for enterprise and government.
                </p>
                <p class="text-base text-white-secondary leading-relaxed">
                    We are dedicated to developing solutions that empower progress, foster connection, and create a better tomorrow. We also partner with academic institutions to build capacity for the next generation through innovation labs and research facilities.
                </p>
            </div>
            <div class="aspect-[4/3] overflow-hidden border border-border animate-in animate-in--up stagger-2">
                <img src="{{ asset('images/banner-services.jpg') }}" alt="AIRA Labs — AI-powered platform for mission-critical decisions" class="w-full h-full object-cover" loading="lazy">
            </div>
        </div>
    </div>
</section>

{{-- ===== OUR TEAM ===== --}}
<section class="py-24 md:py-32 bg-black border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            <div class="animate-in animate-in--up order-2 lg:order-1">
                <img src="{{ asset('images/our-team.jpg') }}" alt="AIRA Labs team — over 100 years of combined expertise" class="w-full h-auto border border-border" loading="lazy">
            </div>
            <div class="animate-in animate-in--up stagger-2 order-1 lg:order-2">
                <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5">Our Team</p>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">Our Combined Expertise</h2>
                <p class="text-base text-white-secondary leading-relaxed mb-5">
                    Our team brings over 100 years of combined expertise from veterans in AI, technology, marketing, operations, cybersecurity, data privacy, and data science.
                </p>
                <p class="text-base text-white-secondary leading-relaxed">
                    We are on-ground operators, strategists, and partners who understand the unique landscape of the Philippines — from barangay-level operations to national-scale deployments. We don't just build technology; we build capability within your organization.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
@include('partials.cta', [
    'headline' => 'Join Our Mission',
    'description' => 'We are seeking forward-thinking partners to collaborate on building smarter, more resilient communities through AI.',
    'buttonText' => 'Request a Demo',
    'buttonRoute' => 'contact'
])

@endsection
