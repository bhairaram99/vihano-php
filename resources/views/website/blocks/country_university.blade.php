<section class="vo-country-university" id="country-universities"><div class="vo-container vo-country-university-grid">
    <div class="vo-country-university-heading"><span class="vo-country-university-icon"><x-home-icon name="bank" /></span><p class="vo-eyebrow">{{ $data['eyebrow'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2></div>
    <div class="vo-country-university-copy"><h3>{{ $data['name'] ?? '' }}</h3>@foreach(($data['paragraphs'] ?? []) as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
</div></section>
