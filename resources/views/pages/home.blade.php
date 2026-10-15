@extends('layouts.public')

@section('content')

<!-- 1. HERO SECTION -->
<section class="relative min-h-[640px] lg:min-h-[720px] flex items-center bg-slate-950 text-white overflow-hidden py-16 lg:py-24">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0 opacity-30 mix-blend-luminosity">
        <img src="{{ asset('assets/home/Slider-BG.jpg') }}" alt="Vihaan Overseas Study Abroad" class="w-full h-full object-cover">
    </div>
    <!-- Gradient Overlay -->
    <div class="absolute inset-0 z-0 bg-gradient-to-r from-slate-950 via-slate-950/90 to-sky-950/60"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Hero Left Content -->
            <div class="lg:col-span-7 space-y-6">
                <!-- ICEF Badge Pill -->
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-sky-500/10 border border-sky-400/30 text-sky-300 text-xs sm:text-sm font-semibold tracking-wide backdrop-blur-sm">
                    <img src="{{ asset('assets/home/0010J00002C7xhOQAR_badge (1).png') }}" class="h-6 w-auto object-contain" alt="ICEF">
                    <span>Leading Study-abroad Consultant in Gandhinagar</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.1] text-white">
                    Go Beyond <br class="hidden sm:inline">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 via-sky-300 to-amber-300">the Dreams!</span>
                </h1>

                <p class="text-slate-300 text-lg sm:text-xl font-medium max-w-xl leading-relaxed">
                    We offer more than just counseling! Renowned Study Abroad Consultant in Gandhinagar with 10+ years of trust, 5200+ visa approvals, and ICEF-accredited guidance.
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#consultation-form" class="inline-flex items-center gap-2.5 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-extrabold px-8 py-4 rounded-full shadow-lg shadow-sky-600/30 hover:shadow-sky-500/50 hover:scale-[1.02] transition-all text-base">
                        <span>Begin your journey</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ url('/about-us') }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold px-6 py-4 rounded-full backdrop-blur-sm transition-all text-base">
                        <span>Know More</span>
                    </a>
                </div>

                <!-- Stats summary badges in hero -->
                <div class="pt-8 border-t border-slate-800/80 grid grid-cols-2 sm:grid-cols-4 gap-4 text-left">
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-sky-400">5200+</div>
                        <div class="text-xs text-slate-400 mt-0.5">Visa Approvals</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-amber-400">10+</div>
                        <div class="text-xs text-slate-400 mt-0.5">Years Experience</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400">14200+</div>
                        <div class="text-xs text-slate-400 mt-0.5">Students Success</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-purple-400">97%</div>
                        <div class="text-xs text-slate-400 mt-0.5">Success Rate</div>
                    </div>
                </div>
            </div>

            <!-- Hero Right: Lead Form -->
            <div class="lg:col-span-5">
                <x-consultation-form :captcha="$captcha" />
            </div>

        </div>
    </div>
</section>

<!-- 2. RENOWNED CONSULTANT & ICEF ACCREDITATION SECTION -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-6 relative">
                <div class="relative mx-auto max-w-md lg:max-w-none">
                    <img src="{{ asset('assets/home/Study-abroad-min.png') }}" alt="Study Abroad Consulting" class="rounded-3xl shadow-2xl w-full object-cover">
                    <div class="absolute -bottom-6 -right-6 bg-slate-900 text-white p-5 rounded-2xl shadow-xl border border-slate-800 flex items-center gap-3">
                        <img src="{{ asset('assets/home/0010J00002C7xhOQAR_badge (1).png') }}" class="h-12 w-auto object-contain" alt="ICEF Agency">
                        <div>
                            <div class="font-bold text-sm text-sky-400">ICEF Accredited</div>
                            <div class="text-xs text-slate-300">Certified Global Agency</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-6">
                <div>
                    <span class="text-sky-600 font-bold text-xs uppercase tracking-widest bg-sky-50 px-3 py-1 rounded-full">
                        We offer more than just counseling!
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-3">
                        Renowned Study Abroad Consultant in Gandhinagar
                    </h2>
                </div>

                <p class="text-slate-600 leading-relaxed text-base sm:text-lg">
                    Vihaan Overseas is one prominent study-abroad consultant in Gandhinagar - facilitating inclusive study-abroad services and the best IELTS coaching centre for study aspirants. We actively assist our students to pursue their education in their dream countries. From the preparation of standardized tests to enrollment to the desired universities and to having their first step in the country - we take care of everything!
                </p>

                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <p class="text-slate-700 leading-relaxed text-sm font-medium">
                        Vihaan Overseas is an <strong class="text-slate-900 font-bold">ICEF-accredited agency</strong> where you are guided by the IDP-certified mentors and advisors for your IELTS preparation - helping you achieve the required scores. By choosing us, you get more than just consulting!
                    </p>
                </div>

                <div class="pt-2">
                    <a href="{{ url('/about-us') }}" class="inline-flex items-center gap-2 text-sky-600 font-extrabold hover:text-sky-700 text-base group">
                        <span>Know More About Vihaan Overseas</span>
                        <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 3. TOP STUDY ABROAD DESTINATIONS SECTION -->
<section class="py-20 bg-slate-100/70 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-sky-600 font-bold text-xs uppercase tracking-widest bg-sky-100 px-3 py-1 rounded-full">Global Opportunities</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-3">
                Top Study Abroad Destinations You Can Fly To…
            </h2>
            <p class="text-slate-600 text-base mt-3">
                Choose from world-class education systems with guaranteed guidance, verified admissions, and maximum visa success rates.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $countries = [
                    ['name' => 'USA', 'slug' => 'usa', 'img' => 'assets/home/Study-in-USA-2.jpg', 'flag' => 'assets/country/united-states.png', 'desc' => 'World-leading universities, high-paying STEM careers, and 3-year OPT.'],
                    ['name' => 'UK', 'slug' => 'uk', 'img' => 'assets/home/Study-in-UK.jpg', 'flag' => 'assets/country/united-kingdom.png', 'desc' => 'Globally acclaimed degrees, 1-year master’s courses, and 2-year PSW.'],
                    ['name' => 'Canada', 'slug' => 'canada', 'img' => 'assets/home/Study-in-Canada.jpg', 'flag' => 'assets/country/Canada.png', 'desc' => 'Affordable education, post-graduation work permits, and PR pathways.'],
                    ['name' => 'Australia', 'slug' => 'australia', 'img' => 'assets/home/Study-in-Australia.jpg', 'flag' => 'assets/country/australia.png', 'desc' => 'Group of Eight institutions, cutting-edge research, and post-study work.'],
                    ['name' => 'Germany', 'slug' => 'germany', 'img' => 'assets/home/Study-in-Germany.jpg', 'flag' => 'assets/country/germany.png', 'desc' => 'Tuition-free public universities, world-class engineering, and 18-month stay-back.'],
                    ['name' => 'Ireland', 'slug' => 'ireland', 'img' => 'assets/home/Study-in-Ireland.jpg', 'flag' => 'assets/country/ireland.png', 'desc' => 'European tech & pharma capital with 2-year post-study work rights.'],
                    ['name' => 'France', 'slug' => 'france', 'img' => 'assets/home/Study-in-France.jpg', 'flag' => 'assets/country/france.png', 'desc' => 'Top business and tech schools, subsidized tuition, and rich lifestyle.'],
                    ['name' => 'Finland', 'slug' => 'finland', 'img' => 'assets/home/Study-in-Finland.jpg', 'flag' => 'assets/country/finland.png', 'desc' => 'Ranked #1 happiest country in the world with innovation-focused universities.'],
                    ['name' => 'Poland', 'slug' => 'poland', 'img' => 'assets/home/Study-in-poland.jpg', 'flag' => 'assets/country/poland.png', 'desc' => 'Affordable European degrees, English-taught programs, and top MBBS colleges.'],
                    ['name' => 'Malta', 'slug' => 'malta', 'img' => 'assets/home/Study-in-Malta.jpg', 'flag' => 'assets/country/malta.png', 'desc' => 'English-speaking Schengen nation with pocket-friendly living costs.'],
                    ['name' => 'New Zealand', 'slug' => 'new-zealand', 'img' => 'assets/home/Study-in-Newzealand.jpg', 'flag' => 'assets/country/new-zealand.png', 'desc' => 'Peaceful nation with all 8 universities ranked in the QS Global Top 3%.'],
                ];
            @endphp

            @foreach($countries as $c)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/80 group flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 overflow-hidden">
                            <img src="{{ asset($c['img']) }}" alt="Study in {{ $c['name'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                            <div class="absolute bottom-3 left-4 flex items-center gap-2">
                                <img src="{{ asset($c['flag']) }}" alt="{{ $c['name'] }} Flag" class="w-6 h-6 object-contain rounded-full border border-white/50 shadow-sm bg-white p-0.5">
                                <span class="text-white font-extrabold text-lg drop-shadow-md">Study in {{ $c['name'] }}</span>
                            </div>
                        </div>
                        <div class="p-5">
                            <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">{{ $c['desc'] }}</p>
                        </div>
                    </div>
                    <div class="px-5 pb-5">
                        <a href="{{ url('/study-abroad/' . $c['slug']) }}" class="block w-full text-center py-2 px-4 rounded-xl text-xs font-bold bg-sky-50 text-sky-700 hover:bg-sky-600 hover:text-white transition-colors">
                            Explore Universities &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. STATS COUNTER BAR -->
<section class="py-16 bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center divide-y lg:divide-y-0 lg:divide-x divide-slate-800">
            <div class="pt-4 lg:pt-0">
                <div class="text-4xl sm:text-5xl font-black text-sky-400">5200+</div>
                <div class="text-sm font-bold text-slate-300 uppercase tracking-wider mt-2">Visa Approvals</div>
                <div class="text-xs text-slate-500 mt-1">Across USA, UK, Canada & Europe</div>
            </div>
            <div class="pt-4 lg:pt-0">
                <div class="text-4xl sm:text-5xl font-black text-amber-400">10+</div>
                <div class="text-sm font-bold text-slate-300 uppercase tracking-wider mt-2">Years of Experience</div>
                <div class="text-xs text-slate-500 mt-1">Guiding students since 2013</div>
            </div>
            <div class="pt-4 lg:pt-0">
                <div class="text-4xl sm:text-5xl font-black text-emerald-400">14200+</div>
                <div class="text-sm font-bold text-slate-300 uppercase tracking-wider mt-2">Students Success</div>
                <div class="text-xs text-slate-500 mt-1">Counseled & placed globally</div>
            </div>
            <div class="pt-4 lg:pt-0">
                <div class="text-4xl sm:text-5xl font-black text-purple-400">97%</div>
                <div class="text-sm font-bold text-slate-300 uppercase tracking-wider mt-2">Success Rate</div>
                <div class="text-xs text-slate-500 mt-1">Visa & admission accuracy</div>
            </div>
        </div>
    </div>
</section>

<!-- 5. COMPREHENSIVE STUDY ABROAD SERVICES -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-sky-600 font-bold text-xs uppercase tracking-widest bg-sky-50 px-3 py-1 rounded-full">End-to-End Assistance</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-3">
                Comprehensive Study Abroad Services
            </h2>
            <p class="text-slate-600 text-base mt-3">
                From initial profiling to your first step in a foreign country, our specialized advisors have you completely covered.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- 1. Career Counseling -->
            <div class="p-8 rounded-3xl bg-slate-50 border border-slate-200/80 hover:border-sky-300 hover:shadow-xl transition-all duration-300 group">
                <div class="w-14 h-14 rounded-2xl bg-sky-500 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-sky-500/30 mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Career Counseling</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-4">
                    Personalized profile evaluation by experienced mentors to map out the ideal courses and universities matching your ambitions and financial parameters.
                </p>
                <a href="{{ url('/services/career-counseling') }}" class="text-sky-600 font-bold text-sm inline-flex items-center gap-1 hover:text-sky-700">
                    <span>Learn More</span> &rarr;
                </a>
            </div>

            <!-- 2. Visa Guidance -->
            <div class="p-8 rounded-3xl bg-slate-50 border border-slate-200/80 hover:border-sky-300 hover:shadow-xl transition-all duration-300 group">
                <div class="w-14 h-14 rounded-2xl bg-emerald-500 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-emerald-500/30 mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Visa Guidance</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-4">
                    Flawless document compilation, financial file structuring, and rigorous mock interview sessions that maintain our remarkable 97% visa success rate.
                </p>
                <a href="{{ url('/services/visa-guidance') }}" class="text-sky-600 font-bold text-sm inline-flex items-center gap-1 hover:text-sky-700">
                    <span>Learn More</span> &rarr;
                </a>
            </div>

            <!-- 3. University Admission -->
            <div class="p-8 rounded-3xl bg-slate-50 border border-slate-200/80 hover:border-sky-300 hover:shadow-xl transition-all duration-300 group">
                <div class="w-14 h-14 rounded-2xl bg-indigo-500 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-indigo-500/30 mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">University Admission</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-4">
                    Direct representation across leading institutions worldwide with assistance on compelling SOPs, LORs, resume polishing, and prompt offer letters.
                </p>
                <a href="{{ url('/services/university-admission') }}" class="text-sky-600 font-bold text-sm inline-flex items-center gap-1 hover:text-sky-700">
                    <span>Learn More</span> &rarr;
                </a>
            </div>

            <!-- 4. Student Accommodation -->
            <div class="p-8 rounded-3xl bg-slate-50 border border-slate-200/80 hover:border-sky-300 hover:shadow-xl transition-all duration-300 group">
                <div class="w-14 h-14 rounded-2xl bg-amber-500 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-amber-500/30 mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Student Accommodation</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-4">
                    Safe, verified, and affordable living solutions abroad including private student rooms, rental apartments, homestays, and PG facilities with Indian families.
                </p>
                <a href="{{ url('/services/student-accommodation') }}" class="text-sky-600 font-bold text-sm inline-flex items-center gap-1 hover:text-sky-700">
                    <span>Learn More</span> &rarr;
                </a>
            </div>

            <!-- 5. Pre Departure Support -->
            <div class="p-8 rounded-3xl bg-slate-50 border border-slate-200/80 hover:border-sky-300 hover:shadow-xl transition-all duration-300 group">
                <div class="w-14 h-14 rounded-2xl bg-rose-500 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-rose-500/30 mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Pre Departure Support</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-4">
                    Cultural orientation, country legal briefings, forex card setup, packing checklists, and post-arrival tips to eliminate settling stress in a new country.
                </p>
                <a href="{{ url('/services/pre-departure-support') }}" class="text-sky-600 font-bold text-sm inline-flex items-center gap-1 hover:text-sky-700">
                    <span>Learn More</span> &rarr;
                </a>
            </div>

            <!-- 6. Education Loan & Financial Aid -->
            <div class="p-8 rounded-3xl bg-slate-50 border border-slate-200/80 hover:border-sky-300 hover:shadow-xl transition-all duration-300 group">
                <div class="w-14 h-14 rounded-2xl bg-teal-500 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-teal-500/30 mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Education Loan Support</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-4">
                    Hassle-free loan disbursement with leading banks and financial institutions for collateral and non-collateral education financing at competitive rates.
                </p>
                <a href="{{ url('/services/education-loan') }}" class="text-sky-600 font-bold text-sm inline-flex items-center gap-1 hover:text-sky-700">
                    <span>Learn More</span> &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 6. BEST IELTS & PTE COACHING SECTION -->
<section class="py-20 bg-slate-950 text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-6 space-y-6">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-amber-400/20 text-amber-300 border border-amber-400/30 uppercase tracking-wider">
                    Over 5000+ Students Coached
                </span>
                
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-tight">
                    Trust Us For Best <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 via-sky-300 to-amber-300">
                        IELTS & PTE Coaching Centre
                    </span><br>
                    in Gandhinagar
                </h2>

                <p class="text-slate-300 text-base leading-relaxed">
                    Achieving target scores is the vital first step toward university admission. Our IDP and British Council certified faculties ensure comprehensive preparation with proven track records of Band 7+ and Band 8+ results.
                </p>

                <!-- Dual Columns: IELTS vs PTE -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                    <!-- IELTS Card -->
                    <div class="p-6 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                        <div class="text-sky-400 font-extrabold text-lg mb-3 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span>
                            IELTS Top-picks:
                        </div>
                        <ul class="space-y-2.5 text-xs sm:text-sm text-slate-300">
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span>Progress Check Reports</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span>Weekly Mock Tests</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span>1:1 Practice Sessions</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span>IDP & British Council Mentors</span>
                            </li>
                        </ul>
                    </div>

                    <!-- PTE Card -->
                    <div class="p-6 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                        <div class="text-amber-400 font-extrabold text-lg mb-3 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                            Score Sharp in PTE:
                        </div>
                        <ul class="space-y-2.5 text-xs sm:text-sm text-slate-300">
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span>Structured Preparation</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span>Latest Practice Materials</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span>Daily Interactive Lectures</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span>Periodic Assessment</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="{{ url('/coaching') }}" class="inline-flex items-center gap-2 bg-sky-500 hover:bg-sky-400 text-white font-extrabold px-6 py-3 rounded-xl transition-colors text-sm">
                        <span>Explore Coaching Classes</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Image Right -->
            <div class="lg:col-span-6">
                <div class="relative">
                    <img src="{{ asset('assets/home/Vihaan-IELTS-and-PTE-Coaching.webp') }}" alt="Vihaan IELTS and PTE Coaching Classes" class="rounded-3xl shadow-2xl border border-slate-800 w-full object-cover">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 7. REAL GOOGLE REVIEWS SECTION -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-slate-200 shadow-sm text-xs font-bold text-slate-800 mb-3">
                <svg class="w-4 h-4 text-amber-400 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span>Google Verified Reviews</span>
                <span class="text-slate-400">•</span>
                <span class="text-sky-600 font-extrabold">741 Google Reviews (4.9 / 5)</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                The Ones Who Truly Believed in Us!
            </h2>
            <p class="text-slate-500 text-sm mt-2">
                Vihaan Overseas Pvt. Ltd. - Overseas Education Consultants, IELTS & PTE Classes in Gandhinagar | USA, Canada, UK & More
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $testimonials = [
                    [
                        'name' => 'Harshal Patel',
                        'review' => 'Recently i was able to secure very applausable marks via Vihaan Overseas in my PTE exam under the guidance of the PTE faculty Angel Lydia Benjamin, along with that i was also prepared for my university exam that was for Coventry University, one of the utmost difficulty levels, yet with the perfect guidance i was able to crack it.',
                    ],
                    [
                        'name' => 'Jay Prajapati',
                        'review' => "I'm really thankful to Vihan Overseas for making my abroad process so easy and smooth. The entire team was very professional and supportive throughout the journey. Specially Foram Ma'am and Dipal sir they helped me with everything — from university selection and application to visa guidance and documentation. Highly recommended!",
                    ],
                    [
                        'name' => 'Krishna Vaghela',
                        'review' => 'I had a pleasing experience with Vihaan Overseas !! The IELTS mocks were smooth, with expert faculties who provided particular attention to everybody and assessed feedbacks that significantly improved the skills in all my test segments. The VISA processing is also apt and the counsellor requests the documents that are required before time.',
                    ],
                    [
                        'name' => 'Suresh Parikh',
                        'review' => 'Great service. Always helpful on time. Got our visa in very short time. 👍👍👍👍',
                    ],
                    [
                        'name' => 'Krunal Patel',
                        'review' => 'My experience with vihaan overseas was best so far . All the members are very kind and helpful. Thank you so much for your guidance and constant support.',
                    ],
                    [
                        'name' => 'Ravina Shah',
                        'review' => 'Amazing experience! The team was super supportive, responsive, and made the whole process so much easier. Really grateful for their guidance. Highly recommended!',
                    ],
                    [
                        'name' => 'Sachin Darji',
                        'review' => 'It was a great experience, the staff and my mentor were really patient and welcoming, they guided me just right and helped me reach my goal in the best way possible.',
                    ],
                    [
                        'name' => 'Deep Patel',
                        'review' => 'Friendly staff and nice communication with students and suggest best way for student future.',
                    ],
                ];
            @endphp

            @foreach($testimonials as $t)
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div>
                        <!-- 5 Stars -->
                        <div class="flex items-center gap-1 text-amber-400 mb-3">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed italic">
                            "{{ Str::limit($t['review'], 180) }}"
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center gap-3 mt-4">
                        <div class="w-8 h-8 rounded-full bg-sky-100 text-sky-700 font-bold text-xs flex items-center justify-center">
                            {{ substr($t['name'], 0, 1) }}
                        </div>
                        <div>
                            <div class="font-bold text-xs text-slate-900">{{ $t['name'] }}</div>
                            <div class="text-[10px] text-slate-400">Google Verified Review</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 8. CTA SECTION: GIVE YOUR STUDY ABROAD DREAMS A WINGS -->
<section class="py-16 bg-gradient-to-r from-sky-600 via-sky-500 to-blue-700 text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h2 class="text-3xl sm:text-5xl font-black tracking-tight mb-4">
            Give Your Study Abroad <br class="hidden sm:inline">
            Dreams a Wings!
        </h2>
        <p class="text-sky-100 text-base sm:text-lg max-w-2xl mx-auto mb-8 font-medium">
            Connect with our certified counsellors today for one-on-one personalized university shortlisting and visa assistance.
        </p>
        <a href="#consultation-form" class="inline-flex items-center gap-2 bg-slate-950 hover:bg-slate-900 text-white font-extrabold px-8 py-4 rounded-full shadow-2xl transition-all text-base hover:scale-105">
            <span>Connect with us</span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
    </div>
</section>

<!-- 9. FAQS ACCORDION SECTION -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-sky-600 font-bold text-xs uppercase tracking-widest bg-sky-50 px-3 py-1 rounded-full">Got Questions?</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-3">
                Frequently Asked Questions
            </h2>
        </div>

        <div class="space-y-4" x-data="{ active: 1 }">
            @php
                $faqs = [
                    1 => [
                        'q' => 'What overseas education consultants in Gandhinagar can provide?',
                        'a' => 'An overseas education consultant provides students with profile evaluation, career counseling, the right university and course selection, education loan assistance, and everything else that comes under the study-abroad procedure with updated opportunities.',
                    ],
                    2 => [
                        'q' => 'Can study abroad consultants near me help with language proficiency tests?',
                        'a' => 'Yes, study abroad consultants help students with language proficiency tests. They help you improve your language skills and prepare for IELTS and PTE exams with daily practice sessions and weekly mock tests.',
                    ],
                    3 => [
                        'q' => 'What are the benefits of studying abroad?',
                        'a' => 'Studying abroad comes with quality education, new experiences, adventures, personal growth, and career opportunities. To know all the sides, you can contact a study abroad consultant.',
                    ],
                    4 => [
                        'q' => 'How much it will cost to study abroad?',
                        'a' => 'The cost of studying abroad depends on the country, university, and course you choose. The cost of living, tuition fees, and other expenses also play a decisive role in overall cost.',
                    ],
                    5 => [
                        'q' => 'When should I start planning my study abroad procedure?',
                        'a' => 'We recommend you start planning for a study-abroad program at least one year or intake in advance. This time is enough to prepare and process applications. However, a study abroad consultant can help you throughout the process.',
                    ],
                ];
            @endphp

            @foreach($faqs as $num => $f)
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-colors" :class="{ 'border-sky-300 bg-sky-50/20': active === {{ $num }} }">
                    <button type="button" 
                            @click="active = (active === {{ $num }} ? null : {{ $num }})" 
                            class="w-full px-6 py-4 text-left font-bold text-slate-900 flex items-center justify-between gap-4 text-sm sm:text-base">
                        <span>{{ $num }}. {{ $f['q'] }}</span>
                        <svg class="w-5 h-5 text-sky-600 transition-transform duration-200 flex-shrink-0" :class="{ 'rotate-180': active === {{ $num }} }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="active === {{ $num }}" x-cloak class="px-6 pb-5 pt-1 text-slate-600 text-sm leading-relaxed border-t border-slate-100">
                        {{ $f['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
