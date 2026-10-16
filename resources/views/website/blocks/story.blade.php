<section class="vo-story"><div class="vo-container">
    <p class="vo-eyebrow vo-eyebrow-light">{{ $data['eyebrow'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2>
    <div class="vo-story-copy">@foreach(($data['paragraphs'] ?? []) as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
    <p class="vo-story-closing">{{ $data['closing'] ?? '' }}</p>
    @if(!empty($data['badge_image']))<div class="vo-story-accreditation"><strong>ICEF<br>Accredited</strong><img src="{{ \App\Services\Website::image($data['badge_image']) }}" alt="ICEF accredited agency" width="85" height="100" loading="lazy"></div>@endif
</div></section>
