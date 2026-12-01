<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $meta['title'] ?? $site['site_name'] ?? 'Vihaan Overseas' }}</title>
    <meta name="description" content="{{ $meta['description'] ?? '' }}">
    <meta name="robots" content="{{ $meta['robots'] ?? 'noindex, nofollow' }}">
    <link rel="canonical" href="{{ $meta['canonical'] ?? request()->url() }}">
    <meta property="og:type" content="{{ $meta['og_type'] ?? 'website' }}">
    <meta property="og:title" content="{{ $meta['og_title'] ?? $meta['title'] ?? '' }}">
    <meta property="og:description" content="{{ $meta['og_description'] ?? $meta['description'] ?? '' }}">
    <meta property="og:url" content="{{ $meta['canonical'] ?? request()->url() }}">
    <meta property="og:image" content="{{ $meta['og_image'] ?? '' }}">
    <meta name="twitter:card" content="{{ $meta['twitter_card'] ?? 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $meta['og_title'] ?? $meta['title'] ?? '' }}">
    <meta name="twitter:description" content="{{ $meta['og_description'] ?? $meta['description'] ?? '' }}">
    <meta name="twitter:image" content="{{ $meta['og_image'] ?? '' }}">
    @if(!empty($meta['google_verification']))<meta name="google-site-verification" content="{{ $meta['google_verification'] }}">@endif
    @if(!empty($meta['bing_verification']))<meta name="msvalidate.01" content="{{ $meta['bing_verification'] }}">@endif
    <link rel="icon" href="{{ \App\Services\Website::image($site['site_favicon'] ?? 'assets/Vihaan-Overseas-New-Logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;450;500;550;600;650;700&family=Manrope:wght@400;500;600;650;700;750;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(!empty($meta['schema_json']))<script type="application/ld+json">{!! $meta['schema_json'] !!}</script>@endif
</head>
<body class="vo-home" x-data="{
    mobileOpen: false,
    searchOpen: false,
    navHidden: false,
    lastY: 0,
    topbarH: 41,
    init() {
        this.lastY = window.scrollY || 0;
        this.syncTopbar();
    },
    syncTopbar() {
        if (this.$refs.topbar) this.topbarH = this.$refs.topbar.offsetHeight;
    },
    onScroll() {
        const y = window.scrollY || 0;
        if (this.mobileOpen || this.searchOpen) {
            this.navHidden = false;
            this.lastY = y;
            return;
        }
        if (y <= 20) {
            this.navHidden = false;
        } else if (y > this.lastY + 6 && y > 90) {
            this.navHidden = true;
        } else if (y < this.lastY - 6) {
            this.navHidden = false;
        }
        this.lastY = y;
    }
}" :style="`--vo-topbar-h: ${topbarH}px`" @scroll.window.passive="onScroll()" @resize.window.passive="syncTopbar()" @keydown.escape.window="mobileOpen = false; searchOpen = false">
    <a class="vo-skip" href="#main-content">Skip to content</a>
    @include('website.header')
    <main id="main-content">
        @if(session('success'))<div class="vo-container vo-notice vo-notice-success" role="status">{{ session('success') }}</div>@endif
        @if(session('error') || $errors->any())
            <div class="vo-container vo-notice vo-notice-error" role="alert"><strong>Please check your enquiry:</strong>
                @if(session('error'))<p>{{ session('error') }}</p>@endif
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                <a href="#consultation-form">Return to the form ↓</a>
            </div>
        @endif
        @yield('content')
    </main>
    @include('website.footer')
    @php($callNumber = preg_replace('/[^+0-9]/', '', $site['contact_phone_1'] ?? '+919898487038') ?: '+919898487038')
    <div class="vo-floating-actions">
        <a class="vo-call-fab" href="tel:{{ $callNumber }}" aria-label="Call Vihaan Overseas on {{ $site['contact_phone_1'] ?? '+91 9898487038' }}" title="Call {{ $site['contact_phone_1'] ?? '+91 9898487038' }}"><x-home-icon name="phone" /></a>
        @if(!empty($site['whatsapp_number']))<a class="vo-whatsapp" href="https://wa.me/{{ preg_replace('/\D/', '', $site['whatsapp_number']) }}" target="_blank" rel="noopener noreferrer" aria-label="Chat with Vihaan Overseas on WhatsApp" title="Chat on WhatsApp"><x-home-icon name="chat" /></a>@endif
    </div>
</body>
</html>
