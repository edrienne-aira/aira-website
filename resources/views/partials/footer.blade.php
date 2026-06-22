<footer class="bg-black border-t border-border py-20 md:py-24" role="contentinfo">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-16">

            {{-- Brand Column --}}
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="mb-5 block" aria-label="AIRA Labs Home">
                    <img src="{{ asset('images/aira-logo.png') }}" alt="AIRA Labs" class="h-7 w-auto">
                </a>
                <p class="text-sm text-white-tertiary leading-relaxed mb-5 max-w-xs">
                    Providing mission-critical AI to build a smarter, more resilient Philippines.
                </p>
                <div class="flex items-center gap-3 mb-5">
                    <img src="{{ asset('images/certificate.png') }}" alt="DPO/DPS Registered" class="h-10 w-auto" loading="lazy">
                    <span class="text-[11px] text-white-tertiary leading-tight">DPO / DPS<br>Registered</span>
                </div>
                <div class="flex gap-5">
                    <a href="https://www.linkedin.com/company/airalabsai/" class="text-white-tertiary hover:text-white transition-colors" aria-label="LinkedIn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                            <rect width="4" height="12" x="2" y="9" />
                            <circle cx="4" cy="4" r="2" />
                        </svg>
                    </a>
                    <a href="https://www.facebook.com/airalabsai" class="text-white-tertiary hover:text-white transition-colors" aria-label="Facebook">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Solutions --}}
            <div>
                <h4 class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">Solutions</h4>
                <ul class="space-y-3 list-none p-0 m-0">
                    <li><a href="{{ route('solutions') }}" class="text-sm text-white-secondary hover:text-white transition-colors no-underline">AI Automation</a></li>
                    <li><a href="{{ route('solutions') }}" class="text-sm text-white-secondary hover:text-white transition-colors no-underline">AI Agents</a></li>
                    <li><a href="{{ route('solutions') }}" class="text-sm text-white-secondary hover:text-white transition-colors no-underline">Predictive Analytics</a></li>
                    <li><a href="{{ route('solutions') }}" class="text-sm text-white-secondary hover:text-white transition-colors no-underline">Machine Learning</a></li>
                    <li><a href="{{ route('solutions') }}" class="text-sm text-white hover:text-white transition-colors no-underline">View All &rarr;</a></li>
                </ul>
            </div>

            {{-- Company --}}
            <div>
                <h4 class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">Company</h4>
                <ul class="space-y-3 list-none p-0 m-0">
                    <li><a href="{{ route('about') }}" class="text-sm text-white-secondary hover:text-white transition-colors no-underline">About</a></li>
                    <li><a href="{{ route('case-studies') }}" class="text-sm text-white-secondary hover:text-white transition-colors no-underline">Case Studies</a></li>
                    <li><a href="{{ route('blog') }}" class="text-sm text-white-secondary hover:text-white transition-colors no-underline">Insights</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm text-white-secondary hover:text-white transition-colors no-underline">Services</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm text-white-secondary hover:text-white transition-colors no-underline">Contact</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h4 class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">Contact</h4>
                <ul class="space-y-3 list-none p-0 m-0">
                    <li class="flex items-start gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mt-0.5 shrink-0 text-white-tertiary">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        108 Eulogio Rodriguez Jr. Ave, Ugong Norte, Quezon City, 1800
                    </li>
                    <li class="flex items-center gap-3 text-sm text-white-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="shrink-0 text-white-tertiary">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        commandcenter@airalabs.ai
                    </li>

                </ul>
            </div>
        </div>

        {{-- Bottom --}}
        <div class="border-t border-border mt-16 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-xs text-white-tertiary">&copy; {{ date('Y') }} AIRA. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="text-xs text-white-tertiary hover:text-white-secondary transition-colors no-underline">Privacy Policy</a>
                <a href="#" class="text-xs text-white-tertiary hover:text-white-secondary transition-colors no-underline">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>