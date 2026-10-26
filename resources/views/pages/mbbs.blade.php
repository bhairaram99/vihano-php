@extends('layouts.public')

@section('content')

<!-- MBBS Hero Banner -->
<section class="bg-gradient-to-r from-slate-950 via-slate-900 to-sky-950 text-white py-20 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl space-y-4">
            <span class="text-xs font-bold uppercase tracking-widest text-sky-400 bg-sky-900/60 px-3 py-1 rounded-full border border-sky-800">
                Home / Study MBBS Abroad
            </span>
            <h1 class="text-3xl sm:text-5xl font-black text-white leading-tight">
                Study MBBS Abroad
            </h1>
            <p class="text-lg text-slate-300 font-medium leading-relaxed">
                Receive your medical degree from the most popular countries of Europe with the best guidance of Vihaan Overseas.
            </p>
            <div class="pt-2">
                <a href="#consultation-form" class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-extrabold px-8 py-3.5 rounded-full shadow-lg transition-all">
                    <span>Apply Now</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Why Indian Students Should Study MBBS Abroad -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center mb-16">
            <span class="text-sky-600 font-bold text-xs uppercase tracking-widest bg-sky-50 px-3 py-1 rounded-full">Study MBBS in Europe</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-3">
                Why Indian Students should study MBBS Abroad?
            </h2>
            <p class="text-sky-600 font-bold text-lg mt-2">Learn the Medical Magic Abroad!</p>
            <p class="text-slate-600 text-base leading-relaxed mt-4">
                Indian Students with a dream of pursuing an MBBS have a great opportunity in foreign countries like Poland, Georgia, Kazakhstan, and Vietnam where there is no need to crack any exams or face challenges to enter schools due to limited seats. MBBS abroad comes with affordability and safety, especially for Indian students. Foreign medical colleges equip you with modern infrastructure, latest medical technology, and modern laboratories.
            </p>
        </div>

        <!-- Four Countries Comparison Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- 1. Poland -->
            <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/80 hover:shadow-xl hover:border-sky-300 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('assets/country/country-flags/poland.png') }}" class="w-8 h-8 rounded-full border border-slate-200 object-contain p-0.5 bg-white shadow-sm" alt="Poland Flag">
                        <h3 class="text-2xl font-bold text-slate-900">Why Choose Poland for MBBS?</h3>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed mb-6">
                        Poland is a popular destination for studying MBBS abroad due to its affordable tuition, high-quality medical education, and English-language courses. The universities in Poland are equipped with the latest clinical equipment and have a European infrastructure.
                    </p>
                    <ul class="space-y-2.5 text-sm font-semibold text-slate-800">
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Affordability</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>High-quality Education</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Recognition and Licensing</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>English-taught Programs</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Modern Facilities & Internship</span>
                        </li>
                    </ul>
                </div>
                <div class="pt-6">
                    <a href="#consultation-form" class="inline-flex items-center text-xs font-bold text-sky-600 hover:text-sky-700">Apply for Poland MBBS &rarr;</a>
                </div>
            </div>

            <!-- 2. Georgia -->
            <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/80 hover:shadow-xl hover:border-sky-300 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-full bg-red-100 text-red-600 font-bold text-xs flex items-center justify-center border border-red-200 shadow-sm">GE</span>
                        <h3 class="text-2xl font-bold text-slate-900">Why Choose Georgia for MBBS?</h3>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed mb-6">
                        Georgia has become a sought-after destination for Indian students who wish to study MBBS abroad. The MBBS course in Georgia lasts for six years, including one year of internship. The first five years of the course are focused on theoretical studies, with advanced classroom and laboratory sessions.
                    </p>
                    <ul class="space-y-2.5 text-sm font-semibold text-slate-800">
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Globally Recognized Degrees</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Focus on Practical Training</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Highly Affordable</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>MCI / NMC-approved Medical Universities</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Straightforward Admission Process</span>
                        </li>
                    </ul>
                </div>
                <div class="pt-6">
                    <a href="#consultation-form" class="inline-flex items-center text-xs font-bold text-sky-600 hover:text-sky-700">Apply for Georgia MBBS &rarr;</a>
                </div>
            </div>

            <!-- 3. Kazakhstan -->
            <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/80 hover:shadow-xl hover:border-sky-300 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 font-bold text-xs flex items-center justify-center border border-blue-200 shadow-sm">KZ</span>
                        <h3 class="text-2xl font-bold text-slate-900">Why Choose Kazakhstan for MBBS?</h3>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed mb-6">
                        Kazakhstan is one of the most budget-friendly option for Indian students to study MBBS abroad. Medical universities in Kazakhstan are widely recognized by organizations such as WHO, NMC, FAIMER, and WFME that offer high-quality medical care education without any compromise. The total duration of MBBS course in Kazakhstan is 6 years.
                    </p>
                    <ul class="space-y-2.5 text-sm font-semibold text-slate-800">
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Low Fees Structure</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>One-to-one Faculty Interaction</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Equipped with Modern Technology</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Internationally Standardized Program</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Globally Recognized Universities</span>
                        </li>
                    </ul>
                </div>
                <div class="pt-6">
                    <a href="#consultation-form" class="inline-flex items-center text-xs font-bold text-sky-600 hover:text-sky-700">Apply for Kazakhstan MBBS &rarr;</a>
                </div>
            </div>

            <!-- 4. Vietnam -->
            <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/80 hover:shadow-xl hover:border-sky-300 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 font-bold text-xs flex items-center justify-center border border-amber-200 shadow-sm">VN</span>
                        <h3 class="text-2xl font-bold text-slate-900">Why Choose Vietnam for MBBS?</h3>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed mb-6">
                        MBBS in Vietnam can be very rewarding for Indian students as the path to it is all cleared without any NEET complexities. The entrance exam elimination simplifies the process of studying MBBS in Vietnam. Moreover, Vietnam’s medical education curriculum is aligned with global standards to make your education recognized worldwide.
                    </p>
                    <ul class="space-y-2.5 text-sm font-semibold text-slate-800">
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Elimination of NEET Exam Complexities</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Easy Admission Process</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Lower Tuition and Living Costs</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Great Global Job Prospects</span>
                        </li>
                        <li class="flex items-center gap-2 text-emerald-600">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>WHO Accredited Universities</span>
                        </li>
                    </ul>
                </div>
                <div class="pt-6">
                    <a href="#consultation-form" class="inline-flex items-center text-xs font-bold text-sky-600 hover:text-sky-700">Apply for Vietnam MBBS &rarr;</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Medical Journey Features Grid -->
<section class="py-16 bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white">
                Start Your Medical Journey of MBBS Abroad with Vihaan Overseas
            </h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 text-center">
            @php
                $mbbsFeatures = [
                    'Study Materials', 'Career Counseling', '100% Visa Success', 'Exam Registration',
                    'Documentation Support', 'Flexible Regular Batches', 'Guaranteed Admission', 'Standardized Test Preparation'
                ];
            @endphp

            @foreach($mbbsFeatures as $feat)
                <div class="p-5 rounded-2xl bg-white/5 border border-white/10 hover:border-sky-400 transition-colors">
                    <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 mx-auto flex items-center justify-center font-bold mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div class="font-bold text-xs sm:text-sm text-slate-200">{{ $feat }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Medical Admission Consultation Form -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-consultation-form title="Enter the World of Medicine with us!" subtitle="Speak directly with our European MBBS specialists." :captcha="$captcha" />
    </div>
</section>

@endsection
