<nav class="vc-breadcrumb" aria-label="Breadcrumb"><div class="vo-container"><a href="{{ route('home') }}">Home</a> / <a href="{{ url('/services') }}">Services</a> / <span aria-current="page">{{ $data['label'] ?? $page->title }}</span></div></nav>
<section class="vsv-hero">
    <img class="vsv-hero-image" src="{{ \App\Services\Website::image($data['image'] ?? '') }}" alt="{{ $data['image_alt'] ?? '' }}" width="1536" height="1024" fetchpriority="high">
    <div class="vo-container vsv-hero-content">
        <p class="vo-eyebrow">{{ $data['eyebrow'] ?? 'SUPPORT FOR YOUR NEXT CHAPTER' }}</p>
        <h1>{!! nl2br(e($data['heading'] ?? $page->title)) !!}</h1>
        <p class="vsv-hero-description">{{ $data['description'] ?? '' }}</p>
        <a class="vo-button" href="{{ \App\Services\Website::url($data['button_url'] ?? '/contact-us#consultation-form') }}">{{ $data['button_text'] ?? 'Talk to Our Counselor' }}<x-home-icon /></a>
    </div>
</section>
