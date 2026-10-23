<nav class="vc-breadcrumb" aria-label="Breadcrumb"><div class="vo-container"><a href="{{ route('home') }}">Home</a> / <span aria-current="page">Study MBBS Abroad</span></div></nav>
<section class="vm-hero">
    <img class="vm-hero-image" src="{{ \App\Services\Website::image($data['image']) }}" alt="Medical students learning together" width="1920" height="800" fetchpriority="high">
    <div class="vo-container vm-hero-content"><p class="vo-eyebrow">{{ $data['eyebrow'] }}</p><h1>{{ $data['title'] }}</h1><p>{{ $data['description'] }}</p><a class="vo-button" href="{{ \App\Services\Website::url($data['button_url']) }}">{{ $data['button_text'] }} <x-home-icon /></a></div>
</section>
