@extends('layouts.app')

@section('title', 'AIRA Case & Complaints Management — The Future of Case Management')
@section('description', 'A comprehensive digital transformation platform for regulatory bodies and enforcement agencies. Intelligent case intake, adaptive workflow automation, and enterprise-grade security.')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative pt-32 pb-20 md:pt-40 md:pb-28 bg-black overflow-hidden border-b border-border">
    <div class="dot-grid dot-grid--sparse"></div>
    <div class="relative z-[1] max-w-[1280px] mx-auto px-6">
        <p class="hero__label text-xs font-medium tracking-widest uppercase text-white-tertiary mb-6">The Future of Case Management</p>
        <h1 class="hero__title text-3xl md:text-4xl lg:text-6xl font-bold text-white tracking-tighter mb-6 max-w-[800px]">
            Aira Enterprise AI Command Center
        </h1>
        <p class="hero__subtitle text-base md:text-lg text-white-secondary leading-relaxed max-w-lg font-light">
            A comprehensive digital transformation platform designed specifically for regulatory bodies and enforcement agencies.
        </p>
    </div>
</section>

{{-- ===== EXECUTIVE SUMMARY ===== --}}
<section class="py-24 md:py-32 bg-black border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            <div class="animate-in animate-in--up">
                <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5">Intelligent. Secure. Efficient.</p>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">Adaptive Intelligence Response Agent</h2>
                <p class="text-base text-white-secondary leading-relaxed">
                    AIRA bridges the gap between bureaucracy and efficiency. It automates the manual, repetitive tasks of case intake, routing, and analysis, empowering your workforce to focus on high-value decision-making and public service.
                </p>
            </div>
            <div class="bg-black-alt border border-border p-8 md:p-10 animate-in animate-in--up stagger-2">
                <div class="flex items-center gap-3 mb-5">
                    <div class="flex items-center justify-center w-10 h-10 border border-border text-white-tertiary shrink-0">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-white">Built for Regulatory Bodies & Enforcement Agencies</p>
                </div>
                <p class="text-sm text-white-secondary leading-relaxed">From complaint intake to case resolution, AIRA ensures every step is tracked, compliant, and efficient — with full audit trails and enterprise-grade security at every layer.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== THE ARCHITECTURE OF TRUST ===== --}}
<section class="py-24 md:py-32 bg-black-alt border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5 animate-in animate-in--up">Hybrid-Cloud Architecture</p>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up stagger-2">The Architecture of Trust</h2>
            <p class="text-base text-white-secondary mt-5 animate-in animate-in--up stagger-3">AIRA operates on a unique Hybrid-Cloud Architecture, meticulously designed to satisfy the strictest data sovereignty laws while delivering the computational power of modern AI.
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-px bg-border">
            <div class="bg-black-alt p-8 md:p-10 animate-in animate-in--up stagger-1">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v4" />
                        <path d="M12 18v4" />
                        <path d="M4.93 4.93l2.83 2.83" />
                        <path d="M16.24 16.24l2.83 2.83" />
                        <path d="M2 12h4" />
                        <path d="M18 12h4" />
                        <path d="M4.93 19.07l2.83-2.83" />
                        <path d="M16.24 7.76l2.83-2.83" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-white mb-3 tracking-tight">Cloud Engine — The Brain</h3>
                <p class="text-sm text-white-secondary">Application logic and AI processing live in a secure cloud environment. Lightning-fast, scalable, and accessible from anywhere. Handles NLP and complex tasks without slowing your local network.</p>
            </div>
            <div class="bg-black-alt p-8 md:p-10 animate-in animate-in--up stagger-2">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-white mb-3 tracking-tight">On-Premise Vault — The Safe</h3>
                <p class="text-sm text-white-secondary">Case evidence — affidavits, evidence media, PII — stored on a hardened server physically located within your facility. Your most sensitive files never leave your custody.</p>
            </div>
            <div class="bg-black-alt p-8 md:p-10 animate-in animate-in--up stagger-3">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        <path d="M9 12l2 2 4-4" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-white mb-3 tracking-tight">Zero-Knowledge Sync</h3>
                <p class="text-sm text-white-secondary">A specialized encrypted tunnel synchronizes metadata between cloud and on-premise. The cloud knows a file exists for searching, but raw files never leave your custody unless authorized.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== DOCUBRAIN ===== --}}
<section class="py-24 md:py-32 bg-black border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5 animate-in animate-in--up">AIRA DocuBrain&trade;</p>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up stagger-2">The Intelligent Intake Engine</h2>
            <p class="text-base text-white-secondary mt-5 animate-in animate-in--up stagger-3">Transforming unstructured chaos into structured data.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-px bg-border">
            <div class="bg-black p-8 md:p-10 animate-in animate-in--up stagger-1">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-white mb-3 tracking-tight">Universal Ingestion</h3>
                <p class="text-sm text-white-secondary">Accepts evidence in any format — PDFs, Word docs, CCTV footage, or audio recordings. Automatically creates a digital chain of custody by hashing every file upon upload.</p>
            </div>
            <div class="bg-black p-8 md:p-10 animate-in animate-in--up stagger-2">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4" />
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-white mb-3 tracking-tight">Automated Compliance Check</h3>
                <p class="text-sm text-white-secondary">Before a human officer sees a case, AIRA verifies all procedural requirements. Incomplete submissions flagged instantly — eliminating weeks of back-and-forth.</p>
            </div>
            <div class="bg-black p-8 md:p-10 animate-in animate-in--up stagger-3">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-white mb-3 tracking-tight">Semantic Classification</h3>
                <p class="text-sm text-white-secondary">Advanced text analysis reads complaint narratives and understands context. Automatically tags cases with Violation Type and Business Sector for accurate reporting.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== ADAPTIVE WORKFLOW ===== --}}
<section class="py-24 md:py-32 bg-black-alt border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up">Adaptive Workflow Automation</h2>
            <p class="text-base text-white-secondary mt-5 animate-in animate-in--up stagger-2">Streamlining the path from complaint to resolution.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-border">
            @php
            $workflows = [
            ['icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 3h5v5" />
                <path d="M4 20 21 3" />
                <path d="m21 16v5h-5" />
                <path d="M15 15l6 6" />
                <path d="M4 4l5 5" />
            </svg>', 'title' => 'Intelligent Triage & Routing', 'desc' => 'Based on case tags and urgency, AIRA automatically routes files to the exact division responsible — reducing intake bottlenecks to near zero. Gone are the days of manual email forwarding.'],
            ['icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M22 21v-2a4 4 0 0 0-3-3.87M15 3.13a4 4 0 0 1 0 7.75" />
            </svg>', 'title' => 'Algorithmic Officer Assignment', 'desc' => 'AIRA helps Division Chiefs assign cases fairly by analyzing current caseload, expertise, and past performance to suggest the best match for each new complaint.'],
            ['icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20h9" />
                <path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z" />
            </svg>', 'title' => 'Digital Adjudication Chain', 'desc' => 'Draft, review, and sign Orders and Decisions entirely within the platform. Every revision and signature tracked — documents move from Drafting to Review to Final Approval without printing a single page.'],
            ['icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <polyline points="12 6 12 12 16 14" />
            </svg>', 'title' => 'Proactive Deadline Watchdog', 'desc' => 'AIRA tracks statutory deadlines — such as the 15-day rule for answers — and sends escalating alerts to officers and supervisors well in advance, ensuring 100% compliance with legal timelines.'],
            ];
            @endphp
            @foreach($workflows as $i => $wf)
            <div class="bg-black-alt p-8 md:p-10 animate-in animate-in--up stagger-{{ $i + 1 }}">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    {!! $wf['icon'] !!}
                </div>
                <h3 class="text-base font-semibold text-white mb-3 tracking-tight">{{ $wf['title'] }}</h3>
                <p class="text-sm text-white-secondary leading-relaxed">{{ $wf['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== CITIZEN ENGAGEMENT ===== --}}
<section class="py-24 md:py-32 bg-black border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up">Citizen Engagement Portal</h2>
            <p class="text-base text-white-secondary mt-5 animate-in animate-in--up stagger-2">Transparency and accessibility for the public.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-border">
            @php
            $portal = [
            ['icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
            </svg>', 'title' => 'Guided Filing Wizard', 'desc' => 'A user-friendly, step-by-step wizard ensures citizens provide the right information the first time. Allows users to save as draft and return later.'],
            ['icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <path d="M12 16v-4" />
                <path d="M12 8h.01" />
            </svg>', 'title' => '24/7 Virtual Intake Officer', 'desc' => 'AI Chatbot trained on the Data Privacy Act and your internal procedures. Answers FAQs, defines legal terms, guides document notarization — reducing front desk call volume.'],
            ['icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <path d="M12 6v6l4 2" />
            </svg>', 'title' => 'Real-Time Status Transparency', 'desc' => 'Complainants receive a unique, secure tracking token and can log in anytime to see case status: Under Evaluation, Awaiting Assignment, or Decision Released.'],
            ['icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="1" x2="12" y2="23" />
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
            </svg>', 'title' => 'Smart Fee Assessment', 'desc' => 'Automatically calculates necessary filing fees based on complaint complexity and type. Tracks payment status to ensure no case proceeds without proper clearance.'],
            ];
            @endphp
            @foreach($portal as $i => $p)
            <div class="bg-black p-8 md:p-10 animate-in animate-in--up stagger-{{ $i + 1 }}">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    {!! $p['icon'] !!}
                </div>
                <h3 class="text-base font-semibold text-white mb-3 tracking-tight">{{ $p['title'] }}</h3>
                <p class="text-sm text-white-secondary leading-relaxed">{{ $p['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== STRATEGIC COMMAND CENTER ===== --}}
<section class="py-24 md:py-32 bg-black-alt border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-5 animate-in animate-in--up">Leadership Oversight</p>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up stagger-2">Strategic Command Center</h2>
            <p class="text-base text-white-secondary mt-5 animate-in animate-in--up stagger-3">From reactive management to predictive oversight.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-border">
            <div class="bg-black-alt p-8 md:p-10 animate-in animate-in--up stagger-1">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-4 tracking-tight">Conversational Analytics (NLQ)</h3>
                <p class="text-sm text-white-secondary leading-relaxed">Executives can bypass complex database queries. Ask AIRA questions in plain English or Filipino — "Which industry sector had the most complaints last week?" or "Show me the efficiency rating of the Legal Division" — and the system generates charts and reports instantly.</p>
            </div>
            <div class="bg-black-alt p-8 md:p-10 animate-in animate-in--up stagger-2">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-4 tracking-tight">Predictive Anomaly Detection</h3>
                <p class="text-sm text-white-secondary leading-relaxed">AIRA monitors the pulse of public feedback. If it detects a sudden, unusual spike in complaints against a specific entity or sector — potentially indicating a massive data breach — it triggers an Early Warning Alert to leadership for proactive intervention before the issue hits the news.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== SECURITY & COMPLIANCE ===== --}}
<section class="py-24 md:py-32 bg-black border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up">Enterprise-Grade Security & Compliance</h2>
            <p class="text-base text-white-secondary mt-3 animate-in animate-in--up stagger-2">Security is not an add-on; it is the foundation of AIRA.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-border">
            @php
            $security = [
            ['icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>', 'title' => 'Military-Grade Encryption', 'desc' => 'AES-256 at rest; TLS 1.3 in transit. Even if hardware is stolen, data remains unreadable.'],
            ['icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
            </svg>', 'title' => 'Granular Access Control (RBAC)', 'desc' => 'Need-to-Know enforcement. Case files compartmentalized — a records officer cannot see investigator notes, and investigators cannot see cases assigned to others.'],
            ['icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20h9" />
                <path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z" />
            </svg>', 'title' => 'Immutable Audit Trails', 'desc' => 'Every interaction — view, download, edit, delete — is timestamped and logged permanently, creating a forensic trail for internal audits.'],
            ['icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                <polyline points="10 17 15 12 10 7" />
                <line x1="15" y1="12" x2="3" y2="12" />
            </svg>', 'title' => 'Multi-Factor Authentication', 'desc' => 'MFA required for all access. Ensures that a stolen password does not lead to a data breach.'],
            ];
            @endphp
            @foreach($security as $i => $sec)
            <div class="bg-black p-8 md:p-10 animate-in animate-in--up stagger-{{ $i + 1 }}">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    {!! $sec['icon'] !!}
                </div>
                <h3 class="text-base font-semibold text-white mb-3 tracking-tight">{{ $sec['title'] }}</h3>
                <p class="text-sm text-white-secondary leading-relaxed">{{ $sec['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== INTEGRATION ECOSYSTEM ===== --}}
<section class="py-24 md:py-32 bg-black-alt border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter animate-in animate-in--up">Integration Ecosystem</h2>
            <p class="text-base text-white-secondary mt-5 animate-in animate-in--up stagger-2">AIRA is designed to fit into your existing infrastructure, not replace it.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-border">
            <div class="bg-black-alt p-8 md:p-10 animate-in animate-in--up stagger-1">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" />
                        <polyline points="7 11 12 16 17 11" />
                        <line x1="12" y1="16" x2="12" y2="4" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-white mb-3 tracking-tight">Seamless Interoperability</h3>
                <p class="text-sm text-white-secondary leading-relaxed">Connects via secure APIs to your existing registration databases (e.g., NPCRS) and breach notification systems (e.g., DBNMS), creating a unified view of every data subject and respondent.</p>
            </div>
            <div class="bg-black-alt p-8 md:p-10 animate-in animate-in--up stagger-2">
                <div class="flex items-center justify-center w-10 h-10 border border-border mb-5 text-white-tertiary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="3" rx="2" />
                        <path d="M9 12h6" />
                        <path d="M12 9v6" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-white mb-3 tracking-tight">Format Agnostic</h3>
                <p class="text-sm text-white-secondary leading-relaxed">Native handling of standard data exchange formats — JSON, XML, CSV — allowing for easy data migration and streamlined reporting to oversight bodies.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== FEATURE SUMMARY ===== --}}
<section class="py-24 md:py-32 bg-black border-b border-border">
    <div class="max-w-[1280px] mx-auto px-6">
        <div class="max-w-[600px] mb-16 md:mb-20">
            <h2 class="text-3xl md:text-4xl font-bold text-white tracking-tighter animate-in animate-in--up">Feature Summary at a Glance</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-border">
            @php
            $summary = [
            ['feature' => 'Hybrid-Cloud Architecture', 'benefit' => 'Cloud AI processing + on-premise evidence vault = speed meets security with total data sovereignty.'],
            ['feature' => 'Intelligent Ingestion', 'benefit' => 'Processes PDFs, videos, images. OCR makes scanned documents readable and searchable instantly.'],
            ['feature' => 'AI Completeness Check', 'benefit' => 'Validates complaints against procedural rules before submission, drastically reducing rejection rates.'],
            ['feature' => 'Auto-Routing Engine', 'benefit' => 'AI reads the complaint, identifies violation type, and routes to the correct division without manual intervention.'],
            ['feature' => 'Smart Officer Assignment', 'benefit' => 'Suggests the most suitable Investigating Officer based on caseload, expertise, and past performance metrics.'],
            ['feature' => 'Deadline Watchdog', 'benefit' => 'Background monitoring against statutory deadlines with escalating alerts for 100% compliance.'],
            ['feature' => 'Public Service Portal', 'benefit' => 'Secure web portal for filing, fees, and real-time case tracking via unique secure tokens.'],
            ['feature' => '24/7 AI Assistant', 'benefit' => 'Chatbot trained on the Data Privacy Act — answers FAQs and guides filing process day or night.'],
            ['feature' => 'Executive Command Center', 'benefit' => 'Generate complex reports and visualizations by asking questions in plain English or Filipino.'],
            ['feature' => 'Trend Anomaly Detection', 'benefit' => 'Monitors for spikes flagging potential mass breach events — early warning before issues escalate.'],
            ['feature' => 'Bank-Grade Security', 'benefit' => 'AES-256 encryption, Role-Based Access Control, and immutable audit logs on every interaction.'],
            ];
            @endphp
            @foreach($summary as $i => $s)
            <div class="bg-black p-6 animate-in animate-in--up stagger-{{ $i + 1 }}">
                <div class="flex items-start gap-4">
                    <div class="w-1 h-full min-h-[2rem] bg-white/10 shrink-0 mt-0.5"></div>
                    <div>
                        <h4 class="text-sm font-semibold text-white mb-1">{{ $s['feature'] }}</h4>
                        <p class="text-sm text-white-secondary">{{ $s['benefit'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@include('partials.cta', [
'headline' => 'Transform Your Case Management Today',
'description' => 'See how AIRA can automate your case workflows, ensure compliance, and empower your workforce.',
'buttonText' => 'Request a Demo',
'buttonRoute' => 'contact'
])

@endsection