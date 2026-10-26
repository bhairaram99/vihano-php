<section class="vo-hero" aria-labelledby="hero-title">
    <img class="vo-hero-image" src="{{ \App\Services\Website::image($data['image'] ?? '') }}" alt="{{ $data['heading'] ?? '' }}" width="1920" height="960" fetchpriority="high">
    <div class="vo-container vo-hero-inner"><div class="vo-hero-copy">
        @if(!empty($data['eyebrow']))<p class="vo-eyebrow vo-eyebrow-light"><span></span>{{ $data['eyebrow'] }}</p>@endif
        <h1 id="hero-title">{!! nl2br(e($data['heading'] ?? $page->title)) !!}</h1>
        <p class="vo-hero-description">{{ $data['description'] ?? '' }}</p>
        <a href="{{ \App\Services\Website::url($data['button_url'] ?? '') }}" class="vo-button">{{ $data['button_text'] ?? '' }}<x-home-icon /></a>
        @if(!empty($data['trust']))<div class="vo-hero-trust"><span class="vo-trust-seal"><x-home-icon name="shield" /></span><span>{{ $data['trust'] }}</span></div>@endif
    </div></div>
</section>
