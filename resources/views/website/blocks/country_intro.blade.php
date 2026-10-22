<section class="vo-country-intro"><div class="vo-container">
    <p class="vo-eyebrow vo-eyebrow-light">{{ $data['eyebrow'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2>
    @foreach(($data['paragraphs'] ?? []) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
</div></section>
