@extends('layouts.public')

@section('content')
<section class="py-24 sm:py-32 bg-white text-center">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-sky-50 text-sky-600 font-black text-4xl mb-2">
            404
        </div>
        <h1 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight">
            Page Not Found
        </h1>
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
            The study abroad page or resource you are looking for has been moved, unpublished, or does not exist.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4 pt-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-500 text-white font-extrabold px-6 py-3 rounded-full shadow-md transition-all text-sm">
                <span>Return to Homepage</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            </a>
            <a href="{{ url('/contact-us') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold px-6 py-3 rounded-full transition-all text-sm">
                <span>Contact Counselor</span>
            </a>
        </div>
    </div>
</section>
@endsection
