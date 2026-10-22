<nav class="vo-country-breadcrumb" aria-label="Breadcrumb"><div class="vo-container">
    <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ url('/study-abroad') }}">Country</a><span aria-hidden="true">/</span><span aria-current="page">{{ $data['title'] ?? $page->title }}</span>
</div></nav>
<section class="vo-country-hero"><div class="vo-container vo-country-hero-grid">
    <div class="vo-country-hero-copy">
        <p class="vo-eyebrow">{{ $data['eyebrow'] ?? '' }}</p>
        <h1>{!! nl2br(e($data['heading'] ?? $page->title)) !!}</h1>
        <p class="vo-country-hero-description">{{ $data['description'] ?? '' }}</p>
        <a class="vo-button" href="{{ \App\Services\Website::url($data['button_url'] ?? '#consultation-form') }}">{{ $data['button_text'] ?? 'Talk to our counselor' }}<x-home-icon /></a>
        <div class="vo-country-hero-links"><a href="#country-courses">Explore courses</a><span aria-hidden="true">·</span><a href="#country-universities">Find your university <span aria-hidden="true">↗</span></a></div>
    </div>
    <div class="vo-country-hero-art"><img src="{{ \App\Services\Website::image($data['image'] ?? '') }}" alt="Graduates and landmarks of {{ $page->content_json['country'] ?? '' }}" width="960" height="620" fetchpriority="high"></div>
</div></section>
