@extends('layouts.public')

@section('content')

<!-- Contact Hero Banner -->
<section class="bg-slate-950 text-white py-16 sm:py-20 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl space-y-4">
            <span class="text-xs font-bold uppercase tracking-widest text-sky-400 bg-sky-950/80 px-3 py-1 rounded-full border border-sky-800">
                Get In Touch
            </span>
            <h1 class="text-3xl sm:text-5xl font-black text-white leading-tight">
                Contact Vihaan Overseas
            </h1>
            <p class="text-slate-300 text-base sm:text-lg leading-relaxed font-medium">
                Our counselors are ready to answer all your study abroad and test coaching queries. Visit our office or reach out via phone or email.
            </p>
        </div>
    </div>
</section>

<!-- Contact Info & Form -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Left Contact Cards -->
            <div class="lg:col-span-5 space-y-6">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Visit Our Office</h2>
                    <p class="text-slate-500 text-sm mt-1">We welcome you for a walk-in counseling session.</p>
                </div>

                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-4">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-sky-500 text-white flex items-center justify-center flex-shrink-0 shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-slate-900">Head Office Address</div>
                            <div class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                                A-314, Pramukh Arcade, Nr. Reliance Cross Road, Kudasan, Gandhinagar - 382421, Gujarat, India
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 pt-3 border-t border-slate-200">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-slate-900">Phone Numbers</div>
                            <div class="text-xs sm:text-sm text-slate-600 mt-1 space-y-1">
                                <a href="tel:+919898487038" class="hover:text-sky-600 block font-medium">+91 9898487038</a>
                                <a href="tel:+919898487058" class="hover:text-sky-600 block font-medium">+91 9898487058</a>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 pt-3 border-t border-slate-200">
                        <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center flex-shrink-0 shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-slate-900">Email Address</div>
                            <div class="text-xs sm:text-sm text-slate-600 mt-1">
                                <a href="mailto:info@vihaanoverseas.com" class="hover:text-sky-600 font-medium">info@vihaanoverseas.com</a>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 pt-3 border-t border-slate-200">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500 text-white flex items-center justify-center flex-shrink-0 shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-slate-900">Office Working Hours</div>
                            <div class="text-xs sm:text-sm text-slate-600 mt-1 space-y-0.5">
                                <div>Monday to Friday: 10:00 AM – 7:00 PM</div>
                                <div>Saturday: 10:00 AM – 4:00 PM (Sunday Closed)</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Google Map Embed -->
                <div class="rounded-2xl overflow-hidden shadow-lg border border-slate-200 h-64">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3667.6256242392477!2d72.63721957602621!3d23.183863410300438!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395c2b0b462f4477%3A0xc3191f6305aee7dc!2sVihaan%20Overseas%20Pvt.%20Ltd.%20-%20Overseas%20Education%20Consultants%2C%20IELTS%20%26%20PTE%20Classes%20in%20Gandhinagar!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <!-- Right Consultation Form -->
            <div class="lg:col-span-7">
                <x-consultation-form title="Send Us a Message" subtitle="Fill out the form below and an advisor will connect with you within 2 business hours." :captcha="$captcha" />
            </div>

        </div>
    </div>
</section>

@endsection
