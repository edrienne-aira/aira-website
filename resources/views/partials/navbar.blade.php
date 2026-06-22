<header class="navbar fixed top-3 left-4 right-4 h-16 z-[1000]" role="banner">
    <div class="max-w-[1280px] mx-auto px-6 h-full flex items-center gap-6">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center no-underline" aria-label="AIRA Labs Home">
            <img src="{{ asset('images/AIRA Command Center logo.png') }}" alt="AIRA Labs" class="h-8 w-auto">
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden lg:flex items-center gap-6" role="navigation" aria-label="Main navigation">
            <a href="{{ route('home') }}"
               class="text-[14px] font-medium transition-colors duration-200 no-underline
                      {{ request()->routeIs('home') ? 'text-white' : 'text-white-tertiary hover:text-white-secondary' }}">
                Home
            </a>
            <a href="{{ route('about') }}"
               class="text-[14px] font-medium transition-colors duration-200 no-underline
                      {{ request()->routeIs('about') ? 'text-white' : 'text-white-tertiary hover:text-white-secondary' }}">
                About
            </a>
            <a href="{{ route('case-studies') }}"
               class="text-[14px] font-medium transition-colors duration-200 no-underline
                      {{ request()->routeIs('case-studies') ? 'text-white' : 'text-white-tertiary hover:text-white-secondary' }}">
                Case Studies
            </a>
            {{-- Platform Dropdown --}}
            <div class="nav-dropdown">
                <span class="nav-dropdown__trigger text-[14px] font-medium transition-colors duration-200 no-underline
                      {{ request()->routeIs('solutions') ? 'text-white' : 'text-white-tertiary hover:text-white-secondary' }}">
                    Platform
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </span>
                <div class="nav-dropdown__menu">
                    <a href="{{ route('platform.command-center') }}">AIRA Command Center</a>
                    <a href="{{ route('platform.vibecheck') }}">AIRA VibeCheck</a>
                    <a href="{{ route('platform.case-management') }}">AIRA Case &amp; Complaints Management</a>
                </div>
            </div>
            <a href="{{ route('services') }}"
               class="text-[14px] font-medium transition-colors duration-200 no-underline
                      {{ request()->routeIs('services') ? 'text-white' : 'text-white-tertiary hover:text-white-secondary' }}">
                Services
            </a>
            <a href="{{ route('blog') }}"
               class="text-[14px] font-medium transition-colors duration-200 no-underline
                      {{ request()->routeIs('blog') ? 'text-white' : 'text-white-tertiary hover:text-white-secondary' }}">
                News &amp; Insights
            </a>
        </nav>

        {{-- Right group --}}
        <div class="flex items-center gap-3 ml-auto">
            {{-- CTA --}}
            <a href="{{ route('contact') }}"
               class="hidden lg:inline-flex items-center border border-white/20 text-white text-[13px] font-medium px-5 py-2 no-underline
                      hover:bg-white hover:text-black transition-all duration-200">
                Request a Demo
            </a>

            {{-- Dark/Light Toggle -- Desktop --}}
            <button class="theme-toggle hidden lg:inline-flex items-center justify-center w-9 h-9 border border-border text-white-tertiary hover:text-white hover:border-border-hover transition-all duration-200 bg-transparent cursor-pointer"
                    aria-label="Toggle theme" title="Toggle dark/light mode">
                {{-- Sun icon (shown in dark mode) --}}
                <svg class="theme-toggle-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/>
                    <path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                </svg>
                {{-- Moon icon (shown in light mode) --}}
                <svg class="theme-toggle-moon hidden" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                </svg>
            </button>

            {{-- Mobile Toggle --}}
            <button class="navbar__toggle lg:hidden flex flex-col gap-1 p-2 bg-transparent border-0 cursor-pointer"
                    aria-label="Toggle navigation menu" aria-expanded="false">
                <span class="navbar__toggle-bar block w-5 h-px bg-white rounded-none transition-transform duration-300" aria-hidden="true"></span>
                <span class="navbar__toggle-bar block w-5 h-px bg-white rounded-none transition-opacity duration-300" aria-hidden="true"></span>
                <span class="navbar__toggle-bar block w-5 h-px bg-white rounded-none transition-transform duration-300" aria-hidden="true"></span>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div class="navbar__mobile" aria-hidden="true">
        <a href="{{ route('home') }}" class="navbar__mobile-link text-lg font-medium text-white-tertiary no-underline py-3 {{ request()->routeIs('home') ? '!text-white' : '' }}">Home</a>
        <a href="{{ route('about') }}" class="navbar__mobile-link text-lg font-medium text-white-tertiary no-underline py-3 {{ request()->routeIs('about') ? '!text-white' : '' }}">About</a>
        <a href="{{ route('case-studies') }}" class="navbar__mobile-link text-lg font-medium text-white-tertiary no-underline py-3 {{ request()->routeIs('case-studies') ? '!text-white' : '' }}">Case Studies</a>
        <a href="{{ route('solutions') }}" class="navbar__mobile-link text-lg font-medium text-white-tertiary no-underline py-3 {{ request()->routeIs('solutions') ? '!text-white' : '' }}">Platform</a>
        <a href="{{ route('services') }}" class="navbar__mobile-link text-lg font-medium text-white-tertiary no-underline py-3 {{ request()->routeIs('services') ? '!text-white' : '' }}">Services</a>
        <a href="{{ route('blog') }}" class="navbar__mobile-link text-lg font-medium text-white-tertiary no-underline py-3 {{ request()->routeIs('blog') ? '!text-white' : '' }}">News &amp; Insights</a>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center border border-white/20 text-white text-sm font-medium px-6 py-2.5 no-underline mt-4 hover:bg-white hover:text-black transition-all w-fit">
            Request a Demo
        </a>
        {{-- Dark/Light Toggle -- Mobile --}}
        <button class="theme-toggle flex lg:hidden items-center gap-3 w-full mt-4 px-0 py-3 text-left bg-transparent border-0 cursor-pointer text-white-tertiary">
            <span class="w-9 h-9 border border-border flex items-center justify-center">
                <svg class="theme-toggle-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/>
                    <path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                </svg>
                <svg class="theme-toggle-moon hidden" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                </svg>
            </span>
            <span class="theme-toggle-label text-sm font-medium">Light Mode</span>
        </button>
    </div>
</header>
