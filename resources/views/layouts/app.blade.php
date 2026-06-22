<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" id="theme-color" content="#000000">
    <meta name="author" content="AIRA">

    {{-- SEO --}}
    <title>@yield('title', 'AIRA — Intelligence That Amplifies Human Potential')</title>
    <meta name="description" content="@yield('description', 'Enterprise-grade AI solutions that transform data into decisions, operations into advantage.')">
    <meta name="keywords" content="@yield('keywords', 'AI, artificial intelligence, enterprise AI, machine learning, AI consulting, data science')">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('og_title', 'AIRA — Intelligence That Amplifies Human Potential')">
    <meta property="og:description" content="@yield('og_description', 'Enterprise-grade AI solutions that transform data into decisions, operations into advantage.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="AIRA">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', 'AIRA — Intelligence That Amplifies Human Potential')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Enterprise-grade AI solutions that transform data into decisions, operations into advantage.')">

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%23161830'/%3E%3Ccircle cx='22' cy='14' r='4' fill='%23F8B11E'/%3E%3C/svg%3E">

    {{-- Flash-prevention: set theme before paint --}}
    <script>
        (function() {
            var theme = localStorage.getItem('aira-theme');
            if (!theme) {
                theme = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
            }
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.classList.add('theme-transition-active');
            setTimeout(function() {
                document.documentElement.classList.remove('theme-transition-active');
            }, 100);
        })();
    </script>

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- JSON-LD Structured Data --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "AIRA",
        "url": "{{ url('/') }}",
        "description": "Enterprise-grade AI solutions that transform data into decisions.",
        "foundingDate": "2013",
        "contactPoint": {
            "@@type": "ContactPoint",
            "email": "contact@aira.ai",
            "contactType": "sales"
        }
    }
    </script>

    @stack('head')
</head>
<body class="bg-black text-white font-sans antialiased overflow-x-hidden" data-route="{{ Route::currentRouteName() }}">
    <div class="noise-overlay" aria-hidden="true"></div>

    {{-- Skip to content --}}
    <a href="#main-content" class="skip-to-content">Skip to main content</a>

    {{-- Glass backdrop element — floats in sync with the navbar --}}
    <div class="fixed top-3 left-4 right-4 h-24 z-[999] pointer-events-none overflow-hidden rounded-2xl" aria-hidden="true">
        {{-- Base gradient layer with enhanced depth --}}
        <div class="absolute inset-0 bg-gradient-to-b from-white/[0.08] via-white/[0.04] to-transparent"></div>
        {{-- Reflex/refraction layer for simulated glass depth --}}
        <div class="absolute inset-0" style="background: var(--clr-glass-reflex);"></div>
        {{-- Primary radial glow at center --}}
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[70%] h-full bg-gradient-to-b from-white/[0.05] to-transparent blur-2xl"></div>
        {{-- Secondary offset glow for 3D depth perception --}}
        <div class="absolute top-0 left-[20%] w-[30%] h-full bg-gradient-to-b from-white/[0.02] to-transparent blur-xl"></div>
        {{-- Tinted decorative particles (simulate refractive color dispersion) --}}
        <div class="particle-tinted particle-tinted--blue glass-float glass-float--delay-2" style="width:6px;height:6px;top:10%;left:12%;animation-duration:7s;"></div>
        <div class="particle-tinted particle-tinted--purple glass-float glass-float--fast" style="width:4px;height:4px;top:35%;left:25%;animation-duration:5s;"></div>
        <div class="particle-tinted particle-tinted--white glass-float glass-float--slow" style="width:3px;height:3px;top:15%;left:35%;animation-duration:9s;"></div>
        <div class="particle-tinted particle-tinted--blue glass-float glass-float--delay-1" style="width:5px;height:5px;top:40%;left:55%;animation-duration:6s;"></div>
        <div class="particle-tinted particle-tinted--white glass-float" style="width:2px;height:2px;top:20%;left:65%;animation-duration:8s;"></div>
        <div class="particle-tinted particle-tinted--purple glass-float glass-float--slow" style="width:4px;height:4px;top:45%;left:78%;animation-duration:10s;"></div>
        <div class="particle-tinted particle-tinted--blue glass-float glass-float--fast glass-float--delay-3" style="width:3px;height:3px;top:10%;left:88%;animation-duration:5.5s;"></div>
        <div class="particle-tinted particle-tinted--white glass-float glass-float--delay-1" style="width:5px;height:5px;top:30%;left:92%;animation-duration:7.5s;"></div>
        {{-- Subtle edge glow sweep (horizontal) at panel base --}}
        <div class="absolute bottom-0 left-[5%] right-[5%] h-px" style="background: linear-gradient(90deg, transparent 0%, var(--clr-glass-edge-accent) 50%, transparent 100%);"></div>
    </div>

    {{-- Navigation --}}
    @include('partials.navbar')

    {{-- Main Content --}}
    <main id="main-content">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    @stack('scripts')
</body>
</html>
