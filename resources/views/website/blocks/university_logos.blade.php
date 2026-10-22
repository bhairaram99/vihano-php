<section class="vo-country-universities" id="country-universities" x-data="{}"><div class="vo-container">
    <div class="vo-country-section-top"><div><p class="vo-eyebrow">YOUR FUTURE CAMPUS</p><h2>{{ $data['heading'] ?? '' }}</h2></div>
        <div class="vo-country-scroll-buttons"><button type="button" @click="$refs.universities.scrollBy({ left: -350, behavior: 'smooth' })" aria-label="Previous universities" aria-controls="university-list-{{ $blockIndex }}">←</button><button type="button" @click="$refs.universities.scrollBy({ left: 350, behavior: 'smooth' })" aria-label="Next universities" aria-controls="university-list-{{ $blockIndex }}">→</button></div>
    </div>
    <ul class="vo-country-logo-list" id="university-list-{{ $blockIndex }}" x-ref="universities" tabindex="0" aria-label="University logos">
        @foreach(($data['items'] ?? []) as $item)<li><img src="{{ \App\Services\Website::image($item['image'] ?? '') }}" alt="{{ $item['title'] }}" width="230" height="110" loading="lazy"></li>@endforeach
    </ul>
</div></section>
