@extends('layouts.admin')

@section('title', 'Global Settings')
@section('page_title', 'Global Website Settings')

@section('content')
<div class="space-y-8" x-data="{ tab: 'general' }">

    <!-- Action Header -->
    <div class="flex items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Site Administration</div>
            <div class="text-lg font-black text-slate-900">Global Website Configuration</div>
        </div>

        <div class="text-xs text-slate-400">
            Changes take effect immediately on public pages upon saving.
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="border-b border-slate-200 flex gap-4 text-sm font-bold">
        <button type="button" @click="tab = 'general'" :class="tab === 'general' ? 'border-sky-600 text-sky-600 border-b-2' : 'text-slate-500 hover:text-slate-800'" class="pb-3 px-2">
            General & Branding
        </button>
        <button type="button" @click="tab = 'contact'" :class="tab === 'contact' ? 'border-sky-600 text-sky-600 border-b-2' : 'text-slate-500 hover:text-slate-800'" class="pb-3 px-2">
            Contact & Office Details
        </button>
        <button type="button" @click="tab = 'social'" :class="tab === 'social' ? 'border-sky-600 text-sky-600 border-b-2' : 'text-slate-500 hover:text-slate-800'" class="pb-3 px-2">
            Trust Stats & Social Links
        </button>
        <button type="button" @click="tab = 'appearance'" :class="tab === 'appearance' ? 'border-sky-600 text-sky-600 border-b-2' : 'text-slate-500 hover:text-slate-800'" class="pb-3 px-2">
            Appearance & Footer
        </button>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- TAB 1: GENERAL & BRANDING -->
        <div x-show="tab === 'general'" class="bg-white rounded-2xl border border-slate-200/80 p-8 shadow-sm space-y-6">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Company Brand Identity</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Website Name</label>
                    <input type="text" name="site_name" value="{{ \App\Models\SiteSetting::get('site_name') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tagline</label>
                    <input type="text" name="site_tagline" value="{{ \App\Models\SiteSetting::get('site_tagline') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Founded Year</label>
                    <input type="text" name="founded_year" value="{{ \App\Models\SiteSetting::get('founded_year', '2013') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Founder Name</label>
                    <input type="text" name="founder_name" value="{{ \App\Models\SiteSetting::get('founder_name', 'Dipalkumar Chavelikar') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Founder Title / Designation</label>
                    <input type="text" name="founder_title" value="{{ \App\Models\SiteSetting::get('founder_title', 'Founder - Vihaan Overseas Pvt. Ltd.') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Main Header Logo Path</label>
                    <input type="text" name="site_logo" value="{{ \App\Models\SiteSetting::get('site_logo') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">White Footer Logo Path</label>
                    <input type="text" name="site_logo_white" value="{{ \App\Models\SiteSetting::get('site_logo_white') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm font-mono">
                </div>
            </div>
        </div>

        <!-- TAB 2: CONTACT & OFFICE DETAILS -->
        <div x-show="tab === 'contact'" class="bg-white rounded-2xl border border-slate-200/80 p-8 shadow-sm space-y-6">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Contact Information & Office Hours</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Primary Phone Number</label>
                    <input type="text" name="contact_phone_1" value="{{ \App\Models\SiteSetting::get('contact_phone_1') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Secondary Phone Number</label>
                    <input type="text" name="contact_phone_2" value="{{ \App\Models\SiteSetting::get('contact_phone_2') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Official Email Address</label>
                    <input type="email" name="contact_email" value="{{ \App\Models\SiteSetting::get('contact_email') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Office Hours</label>
                    <input type="text" name="office_hours" value="{{ \App\Models\SiteSetting::get('office_hours') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Office Physical Address</label>
                    <textarea name="contact_address" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">{{ \App\Models\SiteSetting::get('contact_address') }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Google Map Embed URL</label>
                    <textarea name="google_map_embed" rows="3" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono">{{ \App\Models\SiteSetting::get('google_map_embed') }}</textarea>
                </div>
            </div>
        </div>

        <!-- TAB 3: TRUST STATS & SOCIAL LINKS -->
        <div x-show="tab === 'social'" class="bg-white rounded-2xl border border-slate-200/80 p-8 shadow-sm space-y-6">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Trust Statistics (Backed by Real Results)</h2>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Visa Approvals</label>
                    <input type="text" name="stat_visa_approvals" value="{{ \App\Models\SiteSetting::get('stat_visa_approvals', '5200+') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Years Experience</label>
                    <input type="text" name="stat_years_experience" value="{{ \App\Models\SiteSetting::get('stat_years_experience', '10+') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Students Success</label>
                    <input type="text" name="stat_students_counseled" value="{{ \App\Models\SiteSetting::get('stat_students_counseled', '14200+') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Success Rate</label>
                    <input type="text" name="stat_success_rate" value="{{ \App\Models\SiteSetting::get('stat_success_rate', '97%') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Google Reviews Count</label>
                    <input type="text" name="google_reviews_count" value="{{ \App\Models\SiteSetting::get('google_reviews_count', '741 Google reviews') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Google Rating Score</label>
                    <input type="text" name="google_rating" value="{{ \App\Models\SiteSetting::get('google_rating', '4.9') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
        </div>

        <!-- TAB 4: APPEARANCE & FOOTER -->
        <div x-show="tab === 'appearance'" class="bg-white rounded-2xl border border-slate-200/80 p-8 shadow-sm space-y-6">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Appearance & Footer Notices</h2>

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Footer Copyright Text</label>
                    <input type="text" name="footer_copyright" value="{{ \App\Models\SiteSetting::get('footer_copyright') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Cookie Notice Banner Message</label>
                    <textarea name="cookie_consent_text" rows="3" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">{{ \App\Models\SiteSetting::get('cookie_consent_text') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-sky-600 hover:bg-sky-500 text-white font-bold py-2.5 px-8 rounded-xl text-xs shadow-md shadow-sky-600/30 transition-all">
                Save Global Settings
            </button>
        </div>
    </form>

</div>
@endsection
