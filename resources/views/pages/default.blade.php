@extends('layouts.public')

@section('content')

<!-- Banner -->
<section class="bg-slate-950 text-white py-16 sm:py-20 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-sky-400 bg-sky-950/80 px-3 py-1 rounded-full border border-sky-800">
                Vihaan Overseas
            </span>
            <h1 class="text-3xl sm:text-5xl font-black text-white leading-tight">
                {{ $page->title }}
            </h1>
        </div>
    </div>
</section>

<!-- Content Sections -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($sections->isNotEmpty())
            <div class="space-y-16">
                @foreach($sections as $section)
                    <div class="space-y-4">
                        @if(!empty($section->section_title))
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                                {{ $section->section_title }}
                            </h2>
                        @endif
                        @if(!empty($section->data['content']))
                            <div class="text-slate-600 leading-relaxed text-base">
                                {!! nl2br(e($section->data['content'])) !!}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="max-w-3xl mx-auto text-slate-600 leading-relaxed text-base space-y-4">
                <p>Content for this page is being curated by our education counselors.</p>
            </div>
        @endif
    </div>
</section>

<!-- Consultation Form -->
<section class="py-20 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-consultation-form :captcha="$captcha" />
    </div>
</section>

@endsection
