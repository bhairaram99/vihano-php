<section class="vo-page-banner"><div class="vo-container">
    <p class="vo-eyebrow vo-eyebrow-light">{{ $data['eyebrow'] ?? '' }}</p>
    <h1>{{ $data['title'] ?? $page->title }}</h1><p>{{ $data['subtitle'] ?? '' }}</p>
    <nav aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>{{ $page->title }}</span></nav>
</div></section>
