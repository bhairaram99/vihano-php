@extends('layouts.public')

@section('content')

@php
    $heroSection = $sections->firstWhere('section_type', 'service_hero');
    $detailSection = $sections->firstWhere('section_type', 'service_detail');
@endphp

<!-- Service Hero -->
<section class="bg-gradient-to-r from-slate-950 via-slate-900 to-sky-950 text-white py-20 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-6">
                <span class="text-xs font-bold uppercase tracking-widest text-sky-400 bg-sky-900/60 px-3 py-1 rounded-full border border-sky-800">
                    {{ $page->title }}
                </span>

                <h1 class="text-3xl sm:text-5xl font-black text-white leading-tight">
                    {{ $heroSection?->data['headline_top'] ?? 'Expert' }} <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-amber-300">
                        {{ $heroSection?->data['headline_highlight'] ?? $page->title }}
                    </span> <br>
                    {{ $heroSection?->data['headline_bottom'] ?? '' }}
                </h1>

                <p class="text-slate-300 text-base sm:text-lg leading-relaxed max-w-xl">
                    {{ $heroSection?->data['subtitle'] ?? 'Personalized, trusted guidance from certified counselors at Vihaan Overseas.' }}
                </p>

                <div class="pt-2">
                    <a href="{{ $heroSection?->data['button_url'] ?? '#consultation-form' }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-extrabold px-8 py-3.5 rounded-full shadow-lg transition-all">
                        <span>{{ $heroSection?->data['button_text'] ?? 'Talk to Our Counselor' }}</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                @if(!empty($heroSection?->data['image']))
                    <div class="relative mx-auto max-w-sm lg:max-w-none">
                        <img src="{{ asset($heroSection->data['image']) }}" alt="{{ $page->title }}" class="rounded-3xl shadow-2xl border border-slate-800 w-full object-cover">
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>

<!-- Service Details Section -->
@if($detailSection)
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto space-y-8">
            <div>
                <span class="text-sky-600 font-bold text-xs uppercase tracking-widest bg-sky-50 px-3 py-1 rounded-full">
                    {{ $detailSection->data['badge'] ?? 'Vihaan Overseas Support' }}
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-3">
                    {{ $detailSection->data['heading'] ?? $page->title }}
                </h2>
                @if(!empty($detailSection->data['tagline']))
                    <p class="text-sky-600 font-bold text-base mt-2">{{ $detailSection->data['tagline'] }}</p>
                @endif
            </div>

            <div class="text-slate-600 text-base leading-relaxed space-y-4">
                {!! nl2br(e($detailSection->data['content'] ?? '')) !!}
            </div>

            @if(!empty($detailSection->data['bullet_points']))
                <div class="pt-6">
                    <h3 class="text-xl font-bold text-slate-900 mb-6">
                        {{ $detailSection->data['bullet_points_title'] ?? 'Key Features:' }}
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($detailSection->data['bullet_points'] as $bp)
                            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                                <div class="font-bold text-slate-900 text-sm mb-1 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-sky-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    <span>{{ $bp['title'] }}</span>
                                </div>
                                <div class="text-slate-600 text-xs leading-relaxed pl-6">{{ $bp['desc'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
@endif

<!-- Stats Bar -->
<section class="py-14 bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center divide-y lg:divide-y-0 lg:divide-x divide-slate-800">
            <div>
                <div class="text-3xl sm:text-4xl font-black text-sky-400">5200+</div>
                <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mt-1">Visa Approvals</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl font-black text-amber-400">10+</div>
                <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mt-1">Years of Experience</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl font-black text-emerald-400">14200+</div>
                <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mt-1">Students Success</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl font-black text-purple-400">97%</div>
                <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mt-1">Success Rate</div>
            </div>
        </div>
    </div>
</section>

<!-- Consultation Form -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-consultation-form title="Book Your Counselling Session" subtitle="Connect directly with an expert consultant for {{ $page->title }}." :captcha="$captcha" />
    </div>
</section>

@endsection
