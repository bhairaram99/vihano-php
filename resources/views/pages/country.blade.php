@extends('layouts.public')

@section('content')

@php
    $c = $page->content_json ?? [];
    $countryName = $c['country_name'] ?? $page->title;
    $countryImg = $c['image'] ?? 'assets/home/Slider-BG.jpg';
    $countryFlag = $c['flag'] ?? null;
    $countryDesc = $c['description'] ?? '';
@endphp

<!-- Country Banner -->
<section class="relative bg-slate-950 text-white py-20 overflow-hidden">
    <div class="absolute inset-0 opacity-25 mix-blend-luminosity">
        <img src="{{ asset($countryImg) }}" alt="{{ $page->title }}" class="w-full h-full object-cover">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/90 to-sky-950/70"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl space-y-4">
            <div class="flex items-center gap-2">
                @if($countryFlag)
                    <img src="{{ asset($countryFlag) }}" class="w-6 h-6 rounded-full border border-white/50 p-0.5 bg-white object-contain" alt="{{ $countryName }}">
                @endif
                <span class="text-xs font-bold uppercase tracking-widest text-sky-400 bg-sky-950/60 px-3 py-1 rounded-full border border-sky-800">
                    Study Abroad Destination
                </span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-black text-white leading-tight">
                {{ $page->title }}
            </h1>

            <p class="text-lg text-slate-300 font-medium leading-relaxed">
                {{ $countryDesc }}
            </p>

            <div class="pt-2">
                <a href="#consultation-form" class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-extrabold px-8 py-3.5 rounded-full shadow-lg transition-all">
                    <span>Apply for {{ $countryName }}</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Country Overview -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-6">
                <div>
                    <span class="text-sky-600 font-bold text-xs uppercase tracking-widest bg-sky-50 px-3 py-1 rounded-full">
                        Comprehensive Roadmap
                    </span>
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-3">
                        Why Study in {{ $countryName }} with Vihaan Overseas?
                    </h2>
                </div>

                <p class="text-slate-600 leading-relaxed text-base">
                    Studying in {{ $countryName }} opens doors to globally acknowledged qualifications, exceptional post-study work opportunities, and vibrant multicultural campuses. Our team at Vihaan Overseas provides end-to-end support for your admission and visa journey.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-slate-900 text-sm mb-1">Top University Selection</div>
                        <div class="text-slate-600 text-xs">Direct shortlisting tailored to your academic background and test scores.</div>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-slate-900 text-sm mb-1">97% Visa Approval Rate</div>
                        <div class="text-slate-600 text-xs">Meticulous financial documentation and mock embassy interviews.</div>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-slate-900 text-sm mb-1">Scholarship Assistance</div>
                        <div class="text-slate-600 text-xs">Guiding you to merit and need-based international student bursaries.</div>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-slate-900 text-sm mb-1">Post-Arrival & Housing</div>
                        <div class="text-slate-600 text-xs">Safe student accommodation and pre-departure cultural briefings.</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-slate-200">
                    <img src="{{ asset($countryImg) }}" alt="{{ $page->title }}" class="w-full h-80 object-cover">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Stats Bar -->
<section class="py-14 bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center divide-y lg:divide-y-0 lg:divide-x divide-slate-800">
            <div>
                <div class="text-3xl font-black text-sky-400">5200+</div>
                <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mt-1">Visa Approvals</div>
            </div>
            <div>
                <div class="text-3xl font-black text-amber-400">10+</div>
                <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mt-1">Years of Experience</div>
            </div>
            <div>
                <div class="text-3xl font-black text-emerald-400">14200+</div>
                <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mt-1">Students Success</div>
            </div>
            <div>
                <div class="text-3xl font-black text-purple-400">97%</div>
                <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mt-1">Success Rate</div>
            </div>
        </div>
    </div>
</section>

<!-- Consultation Form -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-consultation-form title="Plan Your Studies in {{ $countryName }}" subtitle="Book a free 1-on-1 consultation session with our country specialist." :captcha="$captcha" />
    </div>
</section>

@endsection
