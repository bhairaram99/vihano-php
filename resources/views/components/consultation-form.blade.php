@props([
    'captcha' => [],
    'preferredCountry' => '',
    'title' => 'Book Your Free Counselling',
    'subtitle' => 'Our dedicated team of counselors is ready to assist you promptly. Reach out today to book your free consultation.',
    'buttonText' => 'Book Free Consultation',
    'sourcePage' => request()->path(),
])

<div id="consultation-form" 
     class="bg-white rounded-3xl p-6 sm:p-8 lg:p-10 shadow-2xl shadow-sky-950/10 border border-slate-100 relative overflow-hidden"
     x-data="{
         captchaImg: '{{ $captcha['image'] ?? '' }}',
         refreshing: false,
         refreshCaptcha() {
             this.refreshing = true;
             fetch('{{ route('captcha.refresh') }}')
                 .then(res => res.json())
                 .then(data => {
                     this.captchaImg = data.image;
                     this.refreshing = false;
                 })
                 .catch(() => { this.refreshing = false; });
         }
     }">

    <!-- Top Badge / Header -->
    <div class="mb-6 text-center">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800 tracking-wide uppercase mb-2">
            Instant Guidance
        </span>
        <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $title }}</h3>
        <p class="text-slate-500 text-sm mt-1.5 max-w-md mx-auto">{{ $subtitle }}</p>
    </div>

    <form action="{{ route('inquiries.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="source_page" value="{{ $sourcePage }}">
        <!-- Anti-Spam Honeypot -->
        <input type="text" name="website_url_check" class="hidden" tabindex="-1" autocomplete="off">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Full Name -->
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Your Name *</label>
                <input type="text" 
                       name="name" 
                       id="name" 
                       required 
                       value="{{ old('name') }}"
                       placeholder="e.g. Rahul Sharma" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all">
                @error('name')
                    <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Your E-mail *</label>
                <input type="email" 
                       name="email" 
                       id="email" 
                       required 
                       value="{{ old('email') }}"
                       placeholder="rahul@example.com" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all">
                @error('email')
                    <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Phone Number -->
            <div>
                <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Phone Number *</label>
                <input type="tel" 
                       name="phone" 
                       id="phone" 
                       required 
                       value="{{ old('phone') }}"
                       placeholder="+91 98980 00000" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all">
                @error('phone')
                    <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- City -->
            <div>
                <label for="city" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Your City</label>
                <input type="text" 
                       name="city" 
                       id="city" 
                       value="{{ old('city') }}"
                       placeholder="e.g. Gandhinagar, Ahmedabad" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all">
            </div>

            <!-- Preferred Country -->
            <div>
                <label for="preferred_country" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Select Preferred Country</label>
                <select name="preferred_country" 
                        id="preferred_country" 
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all bg-white text-slate-700">
                    <option value="">-- Choose Country --</option>
                    <option value="USA" {{ old('preferred_country', request('country', $preferredCountry)) == 'USA' ? 'selected' : '' }}>Study in USA</option>
                    <option value="UK" {{ old('preferred_country', request('country', $preferredCountry)) == 'UK' ? 'selected' : '' }}>Study in UK</option>
                    <option value="Canada" {{ old('preferred_country', request('country', $preferredCountry)) == 'Canada' ? 'selected' : '' }}>Study in Canada</option>
                    <option value="Australia" {{ old('preferred_country', request('country', $preferredCountry)) == 'Australia' ? 'selected' : '' }}>Study in Australia</option>
                    <option value="Germany" {{ old('preferred_country', request('country', $preferredCountry)) == 'Germany' ? 'selected' : '' }}>Study in Germany</option>
                    <option value="Ireland" {{ old('preferred_country', request('country', $preferredCountry)) == 'Ireland' ? 'selected' : '' }}>Study in Ireland</option>
                    <option value="France" {{ old('preferred_country', request('country', $preferredCountry)) == 'France' ? 'selected' : '' }}>Study in France</option>
                    <option value="Finland" {{ old('preferred_country', request('country', $preferredCountry)) == 'Finland' ? 'selected' : '' }}>Study in Finland</option>
                    <option value="Poland" {{ old('preferred_country', request('country', $preferredCountry)) == 'Poland' ? 'selected' : '' }}>Study in Poland</option>
                    <option value="Malta" {{ old('preferred_country', request('country', $preferredCountry)) == 'Malta' ? 'selected' : '' }}>Study in Malta</option>
                    <option value="New Zealand" {{ old('preferred_country', request('country', $preferredCountry)) == 'New Zealand' ? 'selected' : '' }}>Study in New Zealand</option>
                    <option value="MBBS Abroad" {{ old('preferred_country', request('country', $preferredCountry)) == 'MBBS Abroad' ? 'selected' : '' }}>MBBS Abroad (Poland, Georgia, Kazakhstan, Vietnam)</option>
                    <option value="IELTS / PTE Coaching" {{ old('preferred_country', request('country', $preferredCountry)) == 'IELTS / PTE Coaching' ? 'selected' : '' }}>IELTS & PTE Coaching Only</option>
                </select>
            </div>

            <!-- Latest Education -->
            <div>
                <label for="latest_education" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Latest Education</label>
                <select name="latest_education" 
                        id="latest_education" 
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all bg-white text-slate-700">
                    <option value="">-- Select Education Level --</option>
                    <option value="12th Standard / HSC" {{ old('latest_education') == '12th Standard / HSC' ? 'selected' : '' }}>12th Standard / HSC</option>
                    <option value="Diploma" {{ old('latest_education') == 'Diploma' ? 'selected' : '' }}>Diploma</option>
                    <option value="Bachelor's Degree" {{ old('latest_education') == "Bachelor's Degree" ? 'selected' : '' }}>Bachelor's Degree (Pursuing / Completed)</option>
                    <option value="Master's Degree" {{ old('latest_education') == "Master's Degree" ? 'selected' : '' }}>Master's Degree</option>
                    <option value="Other" {{ old('latest_education') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <!-- Preferred Intake -->
            <div class="sm:col-span-2">
                <label for="preferred_intake" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Preferred Intake</label>
                <select name="preferred_intake" 
                        id="preferred_intake" 
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all bg-white text-slate-700">
                    <option value="">-- Select Intake Session --</option>
                    <option value="Fall (Sept / Oct)" {{ old('preferred_intake') == 'Fall (Sept / Oct)' ? 'selected' : '' }}>Fall (Sept / Oct)</option>
                    <option value="Spring (Jan / Feb)" {{ old('preferred_intake') == 'Spring (Jan / Feb)' ? 'selected' : '' }}>Spring (Jan / Feb)</option>
                    <option value="Summer (May / June)" {{ old('preferred_intake') == 'Summer (May / June)' ? 'selected' : '' }}>Summer (May / June)</option>
                    <option value="Immediate" {{ old('preferred_intake') == 'Immediate' ? 'selected' : '' }}>Next Available Intake</option>
                </select>
            </div>
        </div>

        <!-- Message -->
        <div>
            <label for="message" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Your Message (Optional)</label>
            <textarea name="message" 
                      id="message" 
                      rows="2" 
                      placeholder="Tell us about your target course, test scores, or questions..."
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all">{{ old('message') }}</textarea>
        </div>

        <!-- Verification Captcha -->
        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80">
            <label for="captcha" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Security Verification *</label>
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <div class="flex items-center gap-2">
                    <img src="{{ $captcha['image'] ?? '' }}" :src="captchaImg" alt="Captcha verification code" width="160" height="48" class="h-11 rounded-lg border border-slate-300 shadow-inner bg-slate-900 object-contain">
                    <button type="button" 
                            @click="refreshCaptcha()" 
                            class="p-2 text-sky-600 hover:text-sky-800 hover:bg-sky-50 rounded-lg text-xs font-bold flex items-center gap-1 border border-sky-200 transition-colors"
                            :disabled="refreshing">
                        <svg class="w-4 h-4" :class="{ 'animate-spin': refreshing }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Get Captcha</span>
                    </button>
                </div>
                <input type="text" 
                       name="captcha" 
                       id="captcha" 
                       required 
                       placeholder="Enter Captcha" 
                       class="w-full sm:flex-1 uppercase font-bold tracking-widest px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all">
            </div>
            @error('captcha')
                <span class="text-rose-500 text-xs mt-1 block font-semibold">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" 
                class="w-full bg-gradient-to-r from-sky-600 via-sky-500 to-blue-700 hover:from-sky-500 hover:to-blue-600 text-white font-extrabold py-3.5 px-6 rounded-2xl shadow-xl shadow-sky-600/25 hover:shadow-2xl hover:shadow-sky-600/35 transition-all text-base flex items-center justify-center gap-2">
            <span>{{ $buttonText }}</span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>

        <p class="text-[11px] text-center text-slate-400">
            By submitting, you consent to receive expert counseling calls and messages from Vihaan Overseas. We never share your details.
        </p>
    </form>
</div>
