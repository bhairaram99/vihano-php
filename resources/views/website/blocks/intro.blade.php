<section class="vo-section vo-about"><div class="vo-container vo-about-grid {{ ($data['image_position'] ?? 'right') === 'left' ? 'vo-intro-left' : '' }}">
    <div class="vo-about-copy"><p class="vo-eyebrow">{{ $data['eyebrow'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2>
        @if(!empty($data['subheading']))<p class="vo-lead">{{ $data['subheading'] }}</p>@endif
        @foreach(($data['paragraphs'] ?? []) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
        @if(!empty($data['badge_text']))<div class="vo-intro-badge"><x-home-icon name="shield" /><span>{{ $data['badge_text'] }}</span></div>@endif
        @if(!empty($data['button_text']))<a class="vo-text-link" href="{{ \App\Services\Website::url($data['button_url'] ?? '') }}">{{ $data['button_text'] }}<x-home-icon /></a>@endif
    </div>
    @if(!empty($data['image']))<div class="vo-about-visual"><img src="{{ \App\Services\Website::image($data['image']) }}" alt="{{ $data['heading'] ?? '' }}" width="700" height="540" loading="lazy"></div>@endif
</div></section>
