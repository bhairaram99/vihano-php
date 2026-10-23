<section class="vsv-intro"><div class="vo-container vsv-intro-grid">
    <div class="vsv-intro-photo"><img src="{{ \App\Services\Website::image($data['image'] ?? '') }}" alt="{{ $data['image_alt'] ?? '' }}" width="720" height="680" loading="lazy"></div>
    <div class="vsv-intro-copy"><p class="vo-eyebrow">{{ $data['eyebrow'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2>
        @if(!empty($data['subheading']))<p class="vsv-intro-subheading">{{ $data['subheading'] }}</p>@endif
        @foreach($data['paragraphs'] ?? [] as $paragraph)<p>{{ $paragraph }}</p>@endforeach
    </div>
</div></section>
