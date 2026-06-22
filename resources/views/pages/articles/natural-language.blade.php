@extends('layouts.app')
@section('title', 'AI That Understands Natural Language — and Takes Action — AIRA Labs')
@section('content')
<section class="relative pt-32 pb-20 md:pt-40 md:pb-24 bg-black overflow-hidden border-b border-border"><div class="dot-grid dot-grid--sparse"></div><div class="relative z-[1] max-w-[896px] mx-auto px-6"><p class="text-xs font-medium tracking-widest uppercase text-white-tertiary mb-4">January 21, 2026</p><h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tighter mb-6">AI That Understands Natural Language — and Takes Action</h1></div></section>
<section class="py-16 md:py-24 bg-black"><div class="max-w-[896px] mx-auto px-6"><div class="space-y-5 text-base text-white-secondary leading-relaxed">
<div class="border border-border overflow-hidden"><img src="{{ asset('images/article-natural-language.jpg') }}" alt="AIRA Command Center" class="w-full h-auto" loading="lazy"></div>
<p>With AIRA Command Center, leaders can ask:</p>
<ul class="list-disc pl-6 space-y-2">
<li>"Show me all fire incidents within 2km of City Hall in the last 30 days"</li>
<li>"Which assets are available for medical emergency in Quezon City right now?"</li>
<li>"Show me all reported incidents in the mall from 7pm to 9pm"</li>
<li>What are my customers saying about my service in all my branches?</li>
<li>"Find all incidents involving the keyword 'flooding' from January to March"</li>
</ul>
<p>AIRA's AI doesn't just retrieve data – it searches across all connected systems, analyzes patterns and trends, predicts potential outcomes, recommends the best course of action, automates routine tasks, and continuously monitors the situation as it evolves.</p>
<p>This natural-language, multi-language interface transforms how leaders interact with city or enterprise data, making complex intelligence accessible in seconds, without requiring technical expertise or navigating through multiple systems.</p>
</div><a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-sm font-medium text-white-secondary hover:text-white transition-colors no-underline mt-12">&larr; Back to News &amp; Insights</a></div></section>
@endsection
