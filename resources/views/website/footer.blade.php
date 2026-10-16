<footer class="vo-footer"><div class="vo-container">
<div class="vo-footer-main"><div class="vo-footer-brand">
    <a href="{{ route('home') }}"><img src="{{ \App\Services\Website::image($site['site_logo_white'] ?? '') }}" alt="{{ $site['site_name'] ?? '' }}" width="180" height="55" loading="lazy"></a>
    <p>{{ $site['site_tagline'] ?? '' }}</p><address>{{ $site['contact_address'] ?? '' }}</address>
    @foreach(['contact_phone_1', 'contact_phone_2'] as $key)<a href="tel:{{ preg_replace('/[^+0-9]/', '', $site[$key] ?? '') }}">{{ $site[$key] ?? '' }}</a>@endforeach
    <a href="mailto:{{ $site['contact_email'] ?? '' }}">{{ $site['contact_email'] ?? '' }}</a>
    <div class="vo-socials">@foreach(['instagram', 'facebook', 'youtube', 'linkedin'] as $network)@if(!empty($site[$network.'_url']))<a href="{{ \App\Services\Website::url($site[$network.'_url']) }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($network) }}"><x-social-icon :name="$network" /></a>@endif @endforeach</div>
</div>
@foreach(['footer_destinations', 'footer_quick_links', 'footer_services'] as $location)
<div><h3>{{ $site[$location.'_heading'] ?? $footerMenus->get($location)?->name ?? '' }}</h3><div class="{{ $location === 'footer_destinations' ? 'vo-footer-countries' : '' }}">@foreach(($footerMenus->get($location)?->items ?? collect()) as $link)<a href="{{ \App\Services\Website::url($link->url) }}" target="{{ $link->target }}" @if($link->target === '_blank') rel="noopener noreferrer" @endif>{{ $link->title }}</a>@endforeach</div></div>
@endforeach
</div>
<div class="vo-footer-bottom"><p>{{ $site['footer_copyright'] ?? ('© '.date('Y').' '.($site['site_name'] ?? '').'. All rights reserved.') }}</p><a href="{{ route('admin.login') }}">Admin login</a><a href="#main-content">Back to top ↑</a></div>
</div></footer>
