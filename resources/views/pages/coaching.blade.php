@extends('layouts.public')

@section('content')

<!-- Coaching Banner -->
<section class="bg-slate-950 text-white py-20 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl space-y-4">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400 bg-amber-950/80 px-3 py-1 rounded-full border border-amber-800">
                Gandhinagar's #1 IELTS & PTE Classes
            </span>
            <h1 class="text-3xl sm:text-5xl font-black text-white leading-tight">
                Best IELTS & PTE Coaching <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-amber-300">Centre in Gandhinagar</span>
            </h1>
            <p class="text-slate-300 text-base sm:text-lg leading-relaxed font-medium">
                Certified mentors from IDP and British Council offering structured preparation, daily practice, and regular mock exams to help you hit your target bands.
            </p>
            <div class="pt-2">
                <a href="#consultation-form" class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-extrabold px-8 py-3.5 rounded-full shadow-lg transition-all">
                    <span>Enroll For Demo Class</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Coaching Details Grid -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800 uppercase tracking-wider">
                    Over 5000+ Students Coached
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Structured Test Preparation for Maximum Scores
                </h2>
                <p class="text-slate-600 text-base leading-relaxed">
                    At Vihaan Overseas, our specialized language laboratory and certified trainers ensure that every student masters reading, writing, listening, and speaking with equal precision.
                </p>

                <!-- IELTS & PTE Features -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                        <h3 class="font-extrabold text-slate-900 text-base mb-3 text-sky-600">IELTS Top-Picks</h3>
                        <ul class="space-y-2 text-xs sm:text-sm text-slate-700">
                            <li class="flex items-center gap-2">✓ Progress Check Reports</li>
                            <li class="flex items-center gap-2">✓ Weekly Mock Tests</li>
                            <li class="flex items-center gap-2">✓ 1:1 Practice Sessions</li>
                            <li class="flex items-center gap-2">✓ IDP & British Council Certified</li>
                        </ul>
                    </div>

                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                        <h3 class="font-extrabold text-slate-900 text-base mb-3 text-amber-600">Score Sharp in PTE</h3>
                        <ul class="space-y-2 text-xs sm:text-sm text-slate-700">
                            <li class="flex items-center gap-2">✓ Structured Preparation</li>
                            <li class="flex items-center gap-2">✓ Latest Practice Materials</li>
                            <li class="flex items-center gap-2">✓ Daily Interactive Lectures</li>
                            <li class="flex items-center gap-2">✓ Periodic Assessment</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <img src="{{ asset('assets/home/Vihaan-IELTS-and-PTE-Coaching.webp') }}" alt="Vihaan IELTS & PTE Coaching" class="rounded-3xl shadow-xl border border-slate-200 w-full object-cover">
            </div>

        </div>
    </div>
</section>

<!-- Consultation Form -->
<section class="py-20 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-consultation-form title="Book Your IELTS / PTE Free Demo Class" subtitle="Experience our proven classroom coaching methodology." :captcha="$captcha" />
    </div>
</section>

@endsection
