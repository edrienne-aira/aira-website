@extends('layouts.app')

@section('title', 'Contact AIRA Labs — Request a Demo')
@section('description', 'Get in touch with AIRA Labs. Request a demo, ask about our platform, or explore partnership opportunities. Based in Quezon City, Philippines.')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative pt-32 pb-20 md:pt-40 md:pb-28 bg-black overflow-hidden border-b border-border">
    <div class="dot-grid dot-grid--sparse"></div>
    <div class="relative z-[1] max-w-[1280px] mx-auto px-6">
        <p class="hero__label text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">Contact</p>
        <h1 class="hero__title text-3xl md:text-4xl lg:text-6xl font-bold text-white tracking-tighter mb-6 max-w-[700px]">
            Let's Start a Conversation
        </h1>
        <p class="hero__subtitle text-base md:text-lg text-white-secondary leading-relaxed max-w-lg font-light">
            Whether you're exploring AI for your organization or have a specific project in mind, we'd love to hear from you.
        </p>
    </div>
</section>

{{-- ===== CONTACT FORM + INFO ===== --}}
<section class="py-24 md:py-32 bg-black">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-16 lg:gap-24">

            {{-- Form --}}
            <div class="lg:col-span-3 animate-in animate-in--up">
                <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tighter mb-10">Request a Demo</h2>
                <form class="contact-form space-y-5" novalidate>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="form-group">
                            <label for="name" class="block text-xs font-medium text-white-tertiary mb-2 tracking-widest uppercase">Full Name</label>
                            <input type="text" id="name" name="name" class="form-input" placeholder="Your full name" required>
                            <span class="form-error">Please enter your name.</span>
                        </div>
                        <div class="form-group">
                            <label for="organization" class="block text-xs font-medium text-white-tertiary mb-2 tracking-widest uppercase">Organization</label>
                            <input type="text" id="organization" name="organization" class="form-input" placeholder="Government agency or company">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="form-group">
                            <label for="email" class="block text-xs font-medium text-white-tertiary mb-2 tracking-widest uppercase">Email</label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="you@organization.com" required>
                            <span class="form-error">Please enter a valid email address.</span>
                        </div>
                        <div class="form-group">
                            <label for="phone" class="block text-xs font-medium text-white-tertiary mb-2 tracking-widest uppercase">Phone</label>
                            <input type="tel" id="phone" name="phone" class="form-input" placeholder="+63 9XX XXX XXXX">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="interest" class="block text-xs font-medium text-white-tertiary mb-2 tracking-widest uppercase">I'm Interested In</label>
                        <select id="interest" name="interest" class="form-input form-select">
                            <option value="">Select an option...</option>
                            <option value="command-center">AIRA Command Center</option>
                            <option value="vibecheck">AIRA VibeCheck</option>
                            <option value="vision">AIRA Vision</option>
                            <option value="forge">AIRA Forge</option>
                            <option value="services">AI Services & Consulting</option>
                            <option value="partnership">Partnership</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message" class="block text-xs font-medium text-white-tertiary mb-2 tracking-widest uppercase">Message</label>
                        <textarea id="message" name="message" rows="5" class="form-input resize-y" placeholder="Tell us about your organization and how we can help..." required></textarea>
                        <span class="form-error">Please enter your message.</span>
                    </div>
                    <button type="submit" class="inline-flex items-center bg-white text-black font-medium text-sm px-8 py-3 no-underline hover:bg-white/90 transition-all border-0 cursor-pointer">
                        Send Message
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </form>
                <div class="form-success">
                    <div class="w-14 h-14 border border-border flex items-center justify-center mx-auto mb-6">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-white"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Message Sent</h3>
                    <p class="text-sm text-white-secondary">Thank you for reaching out. Our team typically responds within one business day.</p>
                </div>
            </div>

            {{-- Contact Info --}}
            <div class="lg:col-span-2 animate-in animate-in--up stagger-2">
                <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tighter mb-10">Get in Touch</h2>
                <div class="space-y-8 mb-12">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 border border-border flex items-center justify-center shrink-0">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="text-white-tertiary"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-white mb-1">Visit Us</h3>
                            <p class="text-sm text-white-secondary leading-relaxed">108 Eulogio Rodriguez Jr. Ave<br>Ugong Norte, Quezon City, 1800<br>Philippines</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 border border-border flex items-center justify-center shrink-0">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="text-white-tertiary"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-white mb-1">Email Us</h3>
                            <p class="text-sm text-white-secondary">commandcenter@airalabs.ai</p>
                        </div>
                    </div>
                </div>

                {{-- Map Placeholder --}}
                <div class="aspect-[4/3] bg-black-alt border border-border flex items-center justify-center mb-10">
                    <div class="dot-grid dot-grid--dense w-full h-full"></div>
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="absolute text-white/10"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>

                {{-- Social --}}
                <h3 class="text-xs font-medium text-white-tertiary tracking-widest uppercase mb-4">Follow Us</h3>
                <div class="flex gap-4">
                    <a href="https://www.facebook.com/airalabsai" class="w-9 h-9 border border-border flex items-center justify-center text-white-tertiary hover:text-white hover:border-white/25 transition-colors" aria-label="Facebook">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/company/airalabsai/" class="w-9 h-9 border border-border flex items-center justify-center text-white-tertiary hover:text-white hover:border-white/25 transition-colors" aria-label="LinkedIn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== FAQ ===== --}}
<section class="py-24 md:py-32 bg-black-alt border-t border-border">
    <div class="max-w-[896px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5 animate-in animate-in--up">Quick Answers</p>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up stagger-2">Frequently Asked Questions</h2>
        </div>
        <div class="space-y-px" role="list">
            @php
                $faqs = [
                    ['question' => 'What happens after I request a demo?', 'answer' => 'Our team will review your message and respond within one business day to schedule a personalized demonstration of the AIRA platform tailored to your organization\'s needs.'],
                    ['question' => 'Who can benefit from AIRA Labs?', 'answer' => 'AIRA is built for both public and private sector leaders. Local Government Units (LGUs) use it for public safety and smart governance. Enterprises use it for logistics, operations, and customer insights.'],
                    ['question' => 'Is AIRA designed specifically for the Philippines?', 'answer' => 'Yes. Our technology is designed specifically to address the unique needs, challenges, and opportunities of Filipino communities and enterprises — it is not a one-size-fits-all solution.'],
                    ['question' => 'Do you offer training and support?', 'answer' => 'Absolutely. We provide AI and data science training to government entities, corporations, and academic institutions. All deployments include comprehensive onboarding and ongoing support.'],
                ];
            @endphp
            @foreach($faqs as $i => $faq)
                <div class="accordion__item bg-black border border-border overflow-hidden animate-in animate-in--up stagger-{{ $i + 1 }}">
                    <button class="accordion__trigger w-full flex items-center justify-between p-5 md:p-6 text-left bg-transparent border-0 cursor-pointer" aria-expanded="false">
                        <span class="text-sm md:text-base font-medium text-white pr-4">{{ $faq['question'] }}</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="accordion__icon shrink-0 text-white-tertiary"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="accordion__content">
                        <div class="px-5 md:px-6 pb-5 md:pb-6 text-sm text-white-secondary leading-relaxed">{{ $faq['answer'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
