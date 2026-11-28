<section class="vo-page-banner"><div class="vo-container">
    <p class="vo-eyebrow vo-eyebrow-light">{{ $data['eyebrow'] ?? '' }}</p>
    @php($bannerTitle = $data['title'] ?? $page->title)
    <h1 @class(['vo-banner-single-line' => ($page->slug ?? '') === 'about-us' && mb_strlen($bannerTitle) <= 30])>{{ $bannerTitle }}</h1><p>{{ $data['subtitle'] ?? '' }}</p>
    <nav aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>{{ $page->title }}</span></nav>
</div></section>
