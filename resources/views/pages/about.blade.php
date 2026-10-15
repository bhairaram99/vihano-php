@extends('layouts.public')

@section('content')

<!-- Header Banner -->
<section class="bg-slate-950 text-white py-16 sm:py-20 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl">
            <span class="text-sky-400 font-bold text-xs uppercase tracking-widest bg-sky-950/80 px-3 py-1 rounded-full border border-sky-800/60 mb-4 inline-block">
                About Vihaan Overseas Pvt. Ltd.
            </span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white leading-tight">
                Your Flyover Friend For <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-amber-300">Study Abroad Journey</span>
            </h1>
            <p class="text-slate-300 text-base sm:text-lg mt-4 leading-relaxed font-medium">
                Taking leadership in assisting students for abroad education with personalized guidance, certified mentors, and proven visa excellence since 2013.
            </p>
        </div>
    </div>
</section>

<!-- Story & Leadership Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-6">
                <div>
                    <span class="text-sky-600 font-bold text-xs uppercase tracking-widest bg-sky-50 px-3 py-1 rounded-full">
                        Since 2013
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-3">
                        Simplifying Study Abroad Dreams
                    </h2>
                </div>

                <div class="space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed">
                    <p class="font-semibold text-slate-800">
                        Vihaan Overseas Pvt. Ltd. is an unrivaled study abroad consultant for guiding students toward their study abroad dreams. As a team, we take pride in supporting study aspirants like you throughout the procedure.
                    </p>
                    <p>
                        Our end-to-end support leads students to the right path. We take a stand in providing students with what is right for them and open doors to the other side of life.
                    </p>
                    <p>
                        At Vihaan Overseas Private Limited, we are dedicated to making international education accessible, transparent, and successful for students aspiring to study abroad. Since our establishment in 2013, we have helped hundreds of students navigate the complex process of overseas education and achieve their academic and career goals.
                    </p>
                    <p>
                        Our mission is to provide personalized guidance and end-to-end support throughout the study abroad journey. From selecting the right country, course, and institution to assisting with admissions, visa applications, accommodation, and pre-departure preparations, we ensure that every student receives professional and reliable assistance at every stage.
                    </p>
                    <p>
                        Our experienced team of education counselors carefully evaluates each student's academic background, career aspirations, financial profile, and personal preferences to recommend the most suitable study destinations and institutions. We believe that every student is unique, and therefore, every study abroad plan should be tailored to their individual goals.
                    </p>
                    <p>
                        In addition to overseas education consulting, Vihaan Overseas offers comprehensive IELTS and PTE preparation through experienced and qualified trainers. Our coaching programs are designed to help students achieve their target scores with confidence through structured learning, regular assessments, and personalized mentoring.
                    </p>
                    <p>
                        We continuously stay informed about global education trends, immigration policies, scholarship opportunities, and changing admission requirements to provide students with accurate and up-to-date guidance. Our commitment to professionalism, integrity, and student success has made us a trusted name in overseas education consulting.
                    </p>
                    <p class="font-bold text-slate-900">
                        At Vihaan Overseas Private Limited, we do more than process applications—we help shape futures. Whether you are planning to study in Canada, the United Kingdom, Australia, New Zealand, the United States, Europe, or other leading study destinations, our team is here to guide you every step of the way.
                    </p>
                    <p class="text-sky-600 font-extrabold text-lg">
                        Your Global Education Partner Since 2013.
                    </p>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-8">
                <div class="relative">
                    <img src="{{ asset('assets/home/Study-abroad-min.png') }}" alt="Study Abroad Consulting" class="rounded-3xl shadow-xl w-full object-cover">
                    <div class="absolute -bottom-6 -left-6 bg-slate-900 text-white p-5 rounded-2xl shadow-xl border border-slate-800 flex items-center gap-3">
                        <img src="{{ asset('assets/home/0010J00002C7xhOQAR_badge (1).png') }}" class="h-10 w-auto object-contain" alt="ICEF Agency">
                        <div>
                            <div class="font-bold text-xs text-sky-400">ICEF Agency</div>
                            <div class="text-[11px] text-slate-300">Accredited Counselors</div>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200">
                    <h3 class="font-bold text-base text-slate-900 mb-3">Key Highlights</h3>
                    <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-sky-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>10+ Years of proven counseling expertise (since 2013)</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-sky-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>5,200+ student visa approvals across top destinations</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-sky-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>14,200+ students successfully counseled</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-sky-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>97% visa success rate with 741 verified Google reviews</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Meet the Founder Section -->
<section class="py-20 bg-slate-100/80 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto bg-white rounded-3xl p-8 sm:p-12 shadow-xl border border-slate-200/80">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                <div class="md:col-span-4 text-center">
                    <img src="{{ asset('assets/Vihaan-Overseas-New-Logo.jpg') }}" alt="Dipalkumar Chavelikar - Founder Vihaan Overseas" class="w-40 h-40 object-cover rounded-2xl mx-auto shadow-md border-2 border-slate-100">
                    <h3 class="text-xl font-black text-slate-900 mt-4">Dipalkumar Chavelikar</h3>
                    <p class="text-xs font-bold text-sky-600 uppercase tracking-wider mt-1">Founder - Vihaan Overseas Pvt. Ltd.</p>
                </div>

                <div class="md:col-span-8 space-y-4 text-slate-600 text-sm leading-relaxed border-t md:border-t-0 md:border-l border-slate-100 md:pl-8">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 uppercase tracking-wider mb-2">
                        Leadership Profile
                    </div>
                    <p>
                        Dipalkumar Chavelikar is the visionary Founder of Vihaan Overseas Pvt. Ltd., a leading consultancy dedicated to helping students achieve their dreams of international education. With years of hands-on experience and deep knowledge of global university systems, he has successfully guided hundreds of aspirants through the complex processes of admissions, visas, and career planning.
                    </p>
                    <p>
                        His student-first approach, ethical practices, and result-oriented counselling have established Vihaan Overseas as a trusted name among students and parents alike. Under his leadership, the organisation has built strong networks with reputed institutions across countries like the USA, UK, Canada, Australia, and more.
                    </p>
                    <p>
                        Beyond just education consulting, Dipalkumar is passionate about empowering young individuals to make informed choices that align with their long-term goals. His dedication to transparency, excellence, and personalised guidance continues to inspire both his team and the students he mentors.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<section class="py-16 bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center divide-y lg:divide-y-0 lg:divide-x divide-slate-800">
            <div>
                <div class="text-4xl font-black text-sky-400">5200+</div>
                <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mt-2">Visa Approvals</div>
            </div>
            <div>
                <div class="text-4xl font-black text-amber-400">10+</div>
                <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mt-2">Years of Experience</div>
            </div>
            <div>
                <div class="text-4xl font-black text-emerald-400">14200+</div>
                <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mt-2">Students Success</div>
            </div>
            <div>
                <div class="text-4xl font-black text-purple-400">97%</div>
                <div class="text-xs font-bold text-slate-300 uppercase tracking-wider mt-2">Success Rate</div>
            </div>
        </div>
    </div>
</section>

<!-- Consultation Form Section -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-consultation-form title="Take a Step Forward in Right Direction!" subtitle="Reach out today to consult with our IDP certified mentors." :captcha="$captcha" />
    </div>
</section>

@endsection
