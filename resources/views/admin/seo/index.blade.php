@extends('layouts.admin')

@section('title', 'Global SEO Manager')
@section('page_title', 'Global SEO & Robots Configuration')

@section('content')
<div class="space-y-8">

    <!-- Action Header -->
    <div class="flex items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Search Engine Optimization</div>
            <div class="text-lg font-black text-slate-900">Site-Wide SEO Defaults & Directives</div>
        </div>

        <a href="{{ route('admin.seo.diagnostics') }}" class="inline-flex items-center gap-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold px-4 py-2 rounded-xl text-xs transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <span>Run SEO Technical Diagnostics</span>
        </a>
    </div>

    <!-- Live XML Sitemap Link Notification -->
    <div class="bg-sky-50 border border-sky-200 p-4 rounded-2xl flex items-center justify-between text-xs text-sky-900">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-sky-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Live XML Sitemap is automatically generated and updated: <a href="{{ route('seo.sitemap') }}" target="_blank" class="font-bold underline">{{ route('seo.sitemap') }}</a></span>
        </div>
        <a href="{{ route('seo.sitemap') }}" target="_blank" class="font-bold text-sky-700 hover:text-sky-900">Inspect XML &rarr;</a>
    </div>

    <!-- SEO Settings Form -->
    <form action="{{ route('admin.seo.update') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-6">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Default Metadata (Site-wide Fallback)</h2>

            <div>
                <label for="default_meta_title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Default Meta Title *</label>
                <input type="text" 
                       name="default_meta_title" 
                       id="default_meta_title" 
                       required 
                       value="{{ old('default_meta_title', $defaultTitle) }}" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">
                <span class="text-[11px] text-slate-400 mt-1 block">Used when an individual page has not defined an explicit SEO title.</span>
            </div>

            <div>
                <label for="default_meta_description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Default Meta Description *</label>
                <textarea name="default_meta_description" 
                          id="default_meta_description" 
                          rows="3" 
                          required 
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">{{ old('default_meta_description', $defaultDesc) }}</textarea>
            </div>

            <div>
                <label for="default_og_image" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Default Open Graph Share Image</label>
                <input type="text" 
                       name="default_og_image" 
                       id="default_og_image" 
                       value="{{ old('default_og_image', $defaultOgImage) }}" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-mono focus:border-sky-500 outline-none">
                <span class="text-[11px] text-slate-400 mt-1 block">Default image preview for Facebook, WhatsApp, and LinkedIn shares.</span>
            </div>
        </div>

        <!-- Robots.txt & Environment Directives -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">Robots.txt Editor & Directives</h2>
                <a href="{{ route('seo.robots') }}" target="_blank" class="text-xs text-sky-600 font-bold hover:underline">View Live robots.txt &rarr;</a>
            </div>

            <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 text-xs">
                <strong>Environment Awareness:</strong> On non-production environments (e.g. local / staging), robots.txt will automatically return <code>Disallow: /</code> to prevent accidental staging indexing.
            </div>

            <div>
                <textarea name="robots_txt_content" 
                          id="robots_txt_content" 
                          rows="6" 
                          class="w-full p-4 rounded-xl border border-slate-200 text-xs font-mono bg-slate-950 text-slate-200 focus:border-sky-500 outline-none">{{ old('robots_txt_content', $robotsTxt) }}</textarea>
            </div>
        </div>

        <!-- Search Engine Verification IDs -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Search Engine Verification Metadata</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="google_site_verification" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Google Search Console Verification Code</label>
                    <input type="text" name="google_site_verification" id="google_site_verification" value="{{ old('google_site_verification', $googleVerification) }}" placeholder="e.g. google-site-verification=abc..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono">
                </div>

                <div>
                    <label for="bing_site_verification" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Bing Webmaster Tools Verification Code</label>
                    <input type="text" name="bing_site_verification" id="bing_site_verification" value="{{ old('bing_site_verification', $bingVerification) }}" placeholder="e.g. msvalidate.01=xyz..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono">
                </div>
            </div>
        </div>

        <!-- Google Analytics, Tag Manager & Conversion Tracking Scripts -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">Google Analytics, Tag Manager &amp; Tracking Scripts</h2>
                <p class="text-xs text-slate-500 mt-1">Paste your Google Tag (GA4 / GTM), Meta Pixel, or Ads conversion scripts here. Only rendered on public website pages (excluded from /admin).</p>
            </div>

            <div class="p-3 bg-sky-50 rounded-xl border border-sky-200 text-sky-900 text-xs space-y-1">
                <div><strong>Automatic <code>dataLayer</code> Events Enabled:</strong></div>
                <div>• <code>form_submit_success</code> — fires when a visitor lands on <code>/thank-you</code> after submitting the enquiry form.</div>
                <div>• <code>call_click</code> — fires when a visitor clicks any phone number link (<code>tel:</code>).</div>
                <div>• <code>whatsapp_click</code> — fires when a visitor clicks any WhatsApp chat button.</div>
            </div>

            <div>
                <label for="head_scripts" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Header Tracking Scripts (injected in &lt;head&gt; on all public pages)</label>
                <textarea name="head_scripts"
                          id="head_scripts"
                          rows="6"
                          placeholder="Paste <script async src=&quot;https://www.googletagmanager.com/...&quot;></script> and gtag/GTM snippet here"
                          class="w-full p-4 rounded-xl border border-slate-200 text-xs font-mono bg-slate-950 text-slate-200 focus:border-sky-500 outline-none">{{ old('head_scripts', $headScripts) }}</textarea>
            </div>

            <div>
                <label for="body_scripts" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Body Scripts (injected immediately after &lt;body&gt; on all public pages)</label>
                <textarea name="body_scripts"
                          id="body_scripts"
                          rows="4"
                          placeholder="Optional GTM <noscript> iframe or body tracking snippet"
                          class="w-full p-4 rounded-xl border border-slate-200 text-xs font-mono bg-slate-950 text-slate-200 focus:border-sky-500 outline-none">{{ old('body_scripts', $bodyScripts) }}</textarea>
            </div>

            <div>
                <label for="thank_you_scripts" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Thank You Page Conversion Scripts (injected in &lt;head&gt; on /thank-you only)</label>
                <textarea name="thank_you_scripts"
                          id="thank_you_scripts"
                          rows="4"
                          placeholder="Optional Google Ads conversion event snippet (e.g. gtag('event', 'conversion', ...)) that runs only on /thank-you"
                          class="w-full p-4 rounded-xl border border-slate-200 text-xs font-mono bg-slate-950 text-slate-200 focus:border-sky-500 outline-none">{{ old('thank_you_scripts', $thankYouScripts) }}</textarea>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-sky-600 hover:bg-sky-500 text-white font-bold py-2.5 px-8 rounded-xl text-xs shadow-md shadow-sky-600/30 transition-all">
                Save Global SEO Configuration
            </button>
        </div>
    </form>

</div>
@endsection
