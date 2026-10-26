<nav class="vc-breadcrumb" aria-label="Breadcrumb"><div class="vo-container"><a href="{{ route('home') }}">Home</a> / <a href="{{ url('/coaching') }}">Coaching</a> / <span aria-current="page">Spoken English</span></div></nav>
<section class="vc-hero vs-hero"><div class="vo-container vc-hero-grid">
    <div><p class="vo-eyebrow">FIND YOUR VOICE. OPEN YOUR WORLD.</p><h1>{{ $data['title'] }}</h1><p class="vc-lead">{{ $data['description'] }}</p><a class="vo-button" href="{{ \App\Services\Website::url($data['button_url']) }}">{{ $data['button_text'] }} <x-home-icon /></a><p class="vc-hero-note">Everyday conversations. Real confidence. New possibilities.</p></div>
    <div class="vc-hero-photo"><img src="{{ \App\Services\Website::image($data['image']) }}" alt="Learners practicing spoken English together with a tutor" width="1024" height="1024" fetchpriority="high"><span class="vc-photo-label"><x-home-icon name="chat" /> Your voice has a world to say.</span></div>
</div></section>
