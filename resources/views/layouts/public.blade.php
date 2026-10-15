<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $meta['title'] ?? config('app.name', 'Vihaan Overseas') }}</title>
    <meta name="description" content="{{ $meta['description'] ?? '' }}">
    <link rel="canonical" href="{{ $meta['canonical'] ?? request()->url() }}">
    <meta name="robots" content="{{ $meta['robots'] ?? 'index, follow' }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="{{ $meta['og_type'] ?? 'website' }}">
    <meta property="og:url" content="{{ $meta['og_url'] ?? request()->url() }}">
    <meta property="og:title" content="{{ $meta['og_title'] ?? ($meta['title'] ?? '') }}">
    <meta property="og:description" content="{{ $meta['og_description'] ?? ($meta['description'] ?? '') }}">
    <meta property="og:image" content="{{ $meta['og_image'] ?? asset('assets/home/Slider-BG.jpg') }}">
    <meta property="og:site_name" content="{{ $meta['og_site_name'] ?? 'Vihaan Overseas Pvt. Ltd.' }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="{{ $meta['twitter_card'] ?? 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $meta['og_title'] ?? ($meta['title'] ?? '') }}">
    <meta name="twitter:description" content="{{ $meta['og_description'] ?? ($meta['description'] ?? '') }}">
    <meta name="twitter:image" content="{{ $meta['og_image'] ?? asset('assets/home/Slider-BG.jpg') }}">

    @if(!empty($meta['google_verification']))
        <meta name="google-site-verification" content="{{ $meta['google_verification'] }}">
    @endif
    @if(!empty($meta['bing_verification']))
        <meta name="msvalidate.01" content="{{ $meta['bing_verification'] }}">
    @endif

    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ asset('assets/Vihaan-Overseas-New-Logo.jpg') }}">

    <!-- Fonts: Inter / Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS & JS Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        [x-cloak] { display: none !important; }
    </style>

    @if(!empty($meta['schema_json']))
        <!-- JSON-LD Structured Data -->
        <script type="application/ld+json">
            {!! $meta['schema_json'] !!}
        </script>
    @endif
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-sky-500 selection:text-white" x-data="{ mobileMenuOpen: false }">

    <!-- TOP ANNOUNCEMENT / CONTACT BAR -->
    <div class="bg-slate-900 text-slate-300 text-xs py-2 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-4 flex-wrap justify-center md:justify-start">
                <span class="inline-flex items-center gap-1.5 text-sky-400 font-semibold tracking-wide">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    ICEF Accredited Agency
                </span>
                <span class="hidden sm:inline text-slate-600">|</span>
                <span class="hidden sm:inline-flex items-center gap-1 text-slate-300">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    A-314, Pramukh Arcade, Kudasan, Gandhinagar
                </span>
            </div>
            <div class="flex items-center gap-4">
                <a href="tel:+919898487038" class="hover:text-sky-400 transition-colors flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    +91 9898487038
                </a>
                <a href="tel:+919898487058" class="hover:text-sky-400 transition-colors hidden sm:inline">
                    +91 9898487058
                </a>
                <span class="text-slate-600">|</span>
                <a href="{{ route('admin.login') }}" class="text-slate-400 hover:text-white transition-colors text-[11px] font-medium">
                    Admin Portal
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN HEADER NAVIGATION -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-sm border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('assets/Vihaan-Overseas-Logo___Secondary-scaled.png') }}" 
                         alt="Vihaan Overseas Pvt. Ltd." 
                         class="h-12 w-auto object-contain transition-transform group-hover:scale-[1.02]">
                </a>

                <!-- Desktop Navigation Menu -->
                <nav class="hidden lg:flex items-center gap-1 xl:gap-2">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ request()->is('/') ? 'text-sky-600 bg-sky-50' : 'text-slate-700 hover:text-sky-600 hover:bg-slate-50' }} transition-colors">
                        Home
                    </a>
                    <a href="{{ url('/about-us') }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ request()->is('about-us') ? 'text-sky-600 bg-sky-50' : 'text-slate-700 hover:text-sky-600 hover:bg-slate-50' }} transition-colors">
                        About Us
                    </a>

                    <!-- Countries Dropdown -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:text-sky-600 hover:bg-slate-50 transition-colors flex items-center gap-1">
                            <span>Countries</span>
                            <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute left-0 mt-1 w-64 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50">
                            <a href="{{ url('/study-abroad') }}" class="block px-4 py-2 text-xs font-bold uppercase tracking-wider text-sky-600 bg-sky-50/70 hover:bg-sky-100/70">
                                View All Destinations &rarr;
                            </a>
                            <div class="grid grid-cols-1 divide-y divide-slate-50 text-sm">
                                <a href="{{ url('/study-abroad/usa') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600">
                                    <img src="{{ asset('assets/country/united-states.png') }}" class="w-4 h-4 object-contain" alt="USA">
                                    <span>Study in USA</span>
                                </a>
                                <a href="{{ url('/study-abroad/uk') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600">
                                    <img src="{{ asset('assets/country/united-kingdom.png') }}" class="w-4 h-4 object-contain" alt="UK">
                                    <span>Study in UK</span>
                                </a>
                                <a href="{{ url('/study-abroad/canada') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600">
                                    <img src="{{ asset('assets/country/Canada.png') }}" class="w-4 h-4 object-contain" alt="Canada">
                                    <span>Study in Canada</span>
                                </a>
                                <a href="{{ url('/study-abroad/australia') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600">
                                    <img src="{{ asset('assets/country/australia.png') }}" class="w-4 h-4 object-contain" alt="Australia">
                                    <span>Study in Australia</span>
                                </a>
                                <a href="{{ url('/study-abroad/germany') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600">
                                    <img src="{{ asset('assets/country/germany.png') }}" class="w-4 h-4 object-contain" alt="Germany">
                                    <span>Study in Germany</span>
                                </a>
                                <a href="{{ url('/study-abroad/ireland') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600">
                                    <img src="{{ asset('assets/country/ireland.png') }}" class="w-4 h-4 object-contain" alt="Ireland">
                                    <span>Study in Ireland</span>
                                </a>
                                <a href="{{ url('/study-abroad/france') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600">
                                    <img src="{{ asset('assets/country/france.png') }}" class="w-4 h-4 object-contain" alt="France">
                                    <span>Study in France</span>
                                </a>
                                <a href="{{ url('/study-abroad/finland') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600">
                                    <img src="{{ asset('assets/country/finland.png') }}" class="w-4 h-4 object-contain" alt="Finland">
                                    <span>Study in Finland</span>
                                </a>
                                <a href="{{ url('/study-abroad/poland') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600">
                                    <img src="{{ asset('assets/country/poland.png') }}" class="w-4 h-4 object-contain" alt="Poland">
                                    <span>Study in Poland</span>
                                </a>
                                <a href="{{ url('/study-abroad/malta') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600">
                                    <img src="{{ asset('assets/country/malta.png') }}" class="w-4 h-4 object-contain" alt="Malta">
                                    <span>Study in Malta</span>
                                </a>
                                <a href="{{ url('/study-abroad/new-zealand') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600">
                                    <img src="{{ asset('assets/country/new-zealand.png') }}" class="w-4 h-4 object-contain" alt="New Zealand">
                                    <span>Study in New Zealand</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- MBBS Abroad Link -->
                    <a href="{{ url('/study-mbbs-abroad') }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ request()->is('study-mbbs-abroad') ? 'text-sky-600 bg-sky-50' : 'text-slate-700 hover:text-sky-600 hover:bg-slate-50' }} transition-colors">
                        MBBS Abroad
                    </a>

                    <!-- Services Dropdown -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:text-sky-600 hover:bg-slate-50 transition-colors flex items-center gap-1">
                            <span>Services</span>
                            <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute left-0 mt-1 w-64 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50">
                            <a href="{{ url('/services/career-counseling') }}" class="block px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600 text-sm">
                                Career Counseling
                            </a>
                            <a href="{{ url('/services/student-accommodation') }}" class="block px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600 text-sm">
                                Student Accommodation
                            </a>
                            <a href="{{ url('/services/pre-departure-support') }}" class="block px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600 text-sm">
                                Pre-departure Support
                            </a>
                            <a href="{{ url('/services/visa-guidance') }}" class="block px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600 text-sm">
                                Visa Guidance & Assistance
                            </a>
                            <a href="{{ url('/services/university-admission') }}" class="block px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600 text-sm">
                                University Admission
                            </a>
                            <a href="{{ url('/services/education-loan') }}" class="block px-4 py-2 hover:bg-slate-50 text-slate-700 hover:text-sky-600 text-sm">
                                Education Loan Support
                            </a>
                        </div>
                    </div>

                    <!-- Coaching Link -->
                    <a href="{{ url('/coaching') }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ request()->is('coaching') ? 'text-sky-600 bg-sky-50' : 'text-slate-700 hover:text-sky-600 hover:bg-slate-50' }} transition-colors">
                        Coaching
                    </a>

                    <!-- Contact Us Link -->
                    <a href="{{ url('/contact-us') }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ request()->is('contact-us') ? 'text-sky-600 bg-sky-50' : 'text-slate-700 hover:text-sky-600 hover:bg-slate-50' }} transition-colors">
                        Contact Us
                    </a>
                </nav>

                <!-- Consultation CTA Button -->
                <div class="hidden lg:flex items-center gap-3">
                    <a href="#consultation-form" class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-600 to-blue-700 hover:from-sky-500 hover:to-blue-600 text-white font-bold px-5 py-2.5 rounded-full shadow-md shadow-sky-600/20 hover:shadow-lg hover:shadow-sky-600/30 transition-all text-sm">
                        <span>Free Consultation</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

                <!-- Mobile Hamburger Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" 
                        class="lg:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none"
                        aria-label="Toggle navigation menu">
                    <svg class="w-6 h-6" x-show="!mobileMenuOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg class="w-6 h-6" x-show="mobileMenuOpen" x-cloak fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div x-show="mobileMenuOpen" 
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden bg-white border-b border-slate-200 px-4 pt-2 pb-6 space-y-1 shadow-lg">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-50">Home</a>
            <a href="{{ url('/about-us') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-50">About Us</a>
            <a href="{{ url('/study-abroad') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-50">Study Destinations</a>
            <a href="{{ url('/study-mbbs-abroad') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-50">Study MBBS Abroad</a>
            <a href="{{ url('/services') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-50">Services</a>
            <a href="{{ url('/coaching') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-50">IELTS & PTE Coaching</a>
            <a href="{{ url('/contact-us') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-50">Contact Us</a>
            <div class="pt-3">
                <a href="#consultation-form" @click="mobileMenuOpen = false" class="block w-full text-center bg-sky-600 hover:bg-sky-500 text-white font-bold py-2.5 rounded-lg shadow-sm">
                    Book Free Consultation
                </a>
            </div>
        </div>
    </header>

    <!-- FLASH MESSAGES -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" x-data="{ show: true }" x-show="show">
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-center justify-between text-emerald-800 shadow-sm">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 text-lg leading-none">&times;</button>
            </div>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" x-data="{ show: true }" x-show="show">
            <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 text-rose-800 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2 font-bold text-sm">
                        <svg class="w-5 h-5 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Please correct the errors below:</span>
                    </div>
                    <button @click="show = false" class="text-rose-500 hover:text-rose-700 text-lg leading-none">&times;</button>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1">
                    @if(session('error'))
                        <li>{{ session('error') }}</li>
                    @endif
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- MAIN PAGE CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 pt-16 pb-12 border-t border-slate-900 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-800/80">
                <!-- Column 1: Brand & Contact -->
                <div class="lg:col-span-2 space-y-4">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img src="{{ asset('assets/vihaan-logo-white.png') }}" alt="Vihaan Overseas Pvt. Ltd." class="h-10 w-auto">
                    </a>
                    <p class="text-xs text-sky-400 font-semibold tracking-wider uppercase">Your Flyover Friend For Study Abroad Journey</p>
                    <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                        Vihaan Overseas Pvt. Ltd. is an ICEF-accredited study abroad consultant and premier IELTS & PTE coaching centre in Gandhinagar, empowering students to achieve their global academic aspirations since 2013.
                    </p>
                    <div class="space-y-2 text-sm text-slate-300 pt-2">
                        <p class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-sky-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>A-314, Pramukh Arcade, Nr. Reliance Cross Road, Kudasan, Gandhinagar - 382421</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-sky-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:+919898487038" class="hover:text-white transition-colors">+91 9898487038</a>
                            <span class="text-slate-600">/</span>
                            <a href="tel:+919898487058" class="hover:text-white transition-colors">+91 9898487058</a>
                        </p>
                    </div>
                </div>

                <!-- Column 2: Study Abroad Destinations -->
                <div>
                    <h3 class="text-white font-bold text-sm tracking-wider uppercase mb-4">Study Abroad</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ url('/study-abroad/usa') }}" class="hover:text-sky-400 transition-colors">Study in USA</a></li>
                        <li><a href="{{ url('/study-abroad/uk') }}" class="hover:text-sky-400 transition-colors">Study in UK</a></li>
                        <li><a href="{{ url('/study-abroad/canada') }}" class="hover:text-sky-400 transition-colors">Study in Canada</a></li>
                        <li><a href="{{ url('/study-abroad/australia') }}" class="hover:text-sky-400 transition-colors">Study in Australia</a></li>
                        <li><a href="{{ url('/study-abroad/germany') }}" class="hover:text-sky-400 transition-colors">Study in Germany</a></li>
                        <li><a href="{{ url('/study-abroad/ireland') }}" class="hover:text-sky-400 transition-colors">Study in Ireland</a></li>
                        <li><a href="{{ url('/study-abroad/france') }}" class="hover:text-sky-400 transition-colors">Study in France</a></li>
                        <li><a href="{{ url('/study-abroad/finland') }}" class="hover:text-sky-400 transition-colors">Study in Finland</a></li>
                        <li><a href="{{ url('/study-abroad/poland') }}" class="hover:text-sky-400 transition-colors">Study in Poland</a></li>
                        <li><a href="{{ url('/study-abroad/malta') }}" class="hover:text-sky-400 transition-colors">Study in Malta</a></li>
                        <li><a href="{{ url('/study-abroad/new-zealand') }}" class="hover:text-sky-400 transition-colors">Study in New Zealand</a></li>
                    </ul>
                </div>

                <!-- Column 3: Services -->
                <div>
                    <h3 class="text-white font-bold text-sm tracking-wider uppercase mb-4">Our Services</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ url('/services/career-counseling') }}" class="hover:text-sky-400 transition-colors">Career Counseling</a></li>
                        <li><a href="{{ url('/services/university-admission') }}" class="hover:text-sky-400 transition-colors">University Admission</a></li>
                        <li><a href="{{ url('/services/visa-guidance') }}" class="hover:text-sky-400 transition-colors">Visa Guidance</a></li>
                        <li><a href="{{ url('/services/student-accommodation') }}" class="hover:text-sky-400 transition-colors">Student Accommodation</a></li>
                        <li><a href="{{ url('/services/pre-departure-support') }}" class="hover:text-sky-400 transition-colors">Pre-departure Support</a></li>
                        <li><a href="{{ url('/services/education-loan') }}" class="hover:text-sky-400 transition-colors">Financial Aid & Loans</a></li>
                        <li><a href="{{ url('/study-mbbs-abroad') }}" class="hover:text-sky-400 transition-colors">MBBS in Europe</a></li>
                    </ul>
                </div>

                <!-- Column 4: Quick Links & Accreditations -->
                <div>
                    <h3 class="text-white font-bold text-sm tracking-wider uppercase mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm mb-6">
                        <li><a href="{{ url('/about-us') }}" class="hover:text-sky-400 transition-colors">About Us</a></li>
                        <li><a href="{{ url('/study-abroad') }}" class="hover:text-sky-400 transition-colors">Countries</a></li>
                        <li><a href="{{ url('/coaching') }}" class="hover:text-sky-400 transition-colors">IELTS & PTE Coaching</a></li>
                        <li><a href="{{ url('/contact-us') }}" class="hover:text-sky-400 transition-colors">Contact Us</a></li>
                        <li><a href="{{ url('/privacy-policy') }}" class="hover:text-sky-400 transition-colors">Privacy Policy</a></li>
                        <li><a href="{{ url('/terms-and-conditions') }}" class="hover:text-sky-400 transition-colors">Terms & Conditions</a></li>
                    </ul>

                    <div class="p-3 bg-slate-900/80 rounded-xl border border-slate-800 text-xs">
                        <span class="block text-slate-300 font-bold mb-1">Accredited & Certified:</span>
                        <div class="flex items-center gap-2">
                            <img src="{{ asset('assets/home/0010J00002C7xhOQAR_badge (1).png') }}" class="h-8 w-auto object-contain" alt="ICEF Agency">
                            <span class="text-[11px] text-slate-400 leading-tight">ICEF Accredited Agency & IDP Certified</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright bar -->
            <div class="pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} Vihaan Overseas Pvt. Ltd. All Rights Reserved.</p>
                <div class="flex items-center gap-6">
                    <a href="{{ url('/privacy-policy') }}" class="hover:text-slate-300">Privacy Policy</a>
                    <a href="{{ url('/terms-and-conditions') }}" class="hover:text-slate-300">Terms & Conditions</a>
                    <a href="{{ route('seo.sitemap') }}" class="hover:text-slate-300">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- COOKIE CONSENT BANNER -->
    <div x-data="{ consentGiven: localStorage.getItem('vihaan_cookie_consent') === 'true' }"
         x-show="!consentGiven"
         x-cloak
         class="fixed bottom-4 left-4 right-4 md:left-auto md:right-4 md:max-w-md z-50 bg-slate-900/95 backdrop-blur-md text-white p-5 rounded-2xl shadow-2xl border border-slate-800 text-xs flex flex-col gap-3">
        <div class="flex items-start justify-between gap-2">
            <span class="font-bold text-sm text-sky-400">Cookie Notice</span>
            <button @click="consentGiven = true; localStorage.setItem('vihaan_cookie_consent', 'true')" class="text-slate-400 hover:text-white">&times;</button>
        </div>
        <p class="text-slate-300 leading-relaxed">
            We use essential cookies to ensure our website operates safely and to evaluate student consultation submissions. By continuing to browse, you agree to our <a href="{{ url('/privacy-policy') }}" class="text-sky-400 underline">Privacy Policy</a>.
        </p>
        <button @click="consentGiven = true; localStorage.setItem('vihaan_cookie_consent', 'true')" class="w-full bg-sky-600 hover:bg-sky-500 text-white font-bold py-2 rounded-lg transition-colors">
            Accept & Continue
        </button>
    </div>

</body>
</html>
