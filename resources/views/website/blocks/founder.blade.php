<section class="vo-section vo-founder-section"><div class="vo-container"><p class="vo-eyebrow">THE PERSON BEHIND THE PURPOSE</p><h2>{{ $data['heading'] ?? '' }}</h2><div class="vo-founder-card">
    <div class="vo-founder-profile"><div class="vo-founder-photo"><img src="{{ \App\Services\Website::image($data['image'] ?? '') }}" alt="{{ $data['name'] ?? '' }}" width="400" height="480" loading="lazy"></div><h3>{{ $data['name'] ?? '' }}</h3><p>{{ $data['role'] ?? '' }}</p></div>
    <div class="vo-founder-copy">@foreach(($data['paragraphs'] ?? []) as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
</div></div></section>
