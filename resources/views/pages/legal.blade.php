@extends('layouts.public')

@section('content')

<!-- Header Banner -->
<section class="bg-slate-950 text-white py-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-sky-400 bg-sky-950/80 px-3 py-1 rounded-full border border-sky-800">
                Legal & Policy
            </span>
            <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                {{ $page->title }}
            </h1>
            <p class="text-xs text-slate-400">Last updated: {{ ($page->updated_at ?? now())->format('F d, Y') }}</p>
        </div>
    </div>
</section>

<!-- Legal Content -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed space-y-6 text-sm sm:text-base">
            @if(!empty($page->content_json['body']))
                {!! nl2br(e($page->content_json['body'])) !!}
            @else
                <p>Welcome to Vihaan Overseas Pvt. Ltd. By accessing our website, you agree to these terms.</p>
            @endif
        </div>
    </div>
</section>

@endsection
