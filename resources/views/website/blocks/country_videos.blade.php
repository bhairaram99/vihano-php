<section class="vo-country-section vo-country-videos"><div class="vo-container">
    <p class="vo-eyebrow">{{ $data['eyebrow'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2>
    <div class="vo-country-video-grid {{ count($data['items'] ?? []) === 1 ? 'vo-country-video-single' : '' }}">@foreach(($data['items'] ?? []) as $item)
        @php($embedUrl = \App\Services\Website::youtubeEmbedUrl($item['url'] ?? ''))
        <article class="vo-country-video-card">
            @if($embedUrl)<iframe src="{{ $embedUrl }}" title="{{ $item['title'] }}" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            @else<div class="vo-country-video-preview"><img src="{{ \App\Services\Website::image($item['image'] ?? '') }}" alt="" width="640" height="360" loading="lazy"><span class="vo-country-video-symbol" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="m9 5 12 7-12 7V5Z"/></svg></span><span class="vo-country-video-soon">Video coming soon</span></div>@endif
            <h3>{{ $item['title'] }}</h3>
        </article>
    @endforeach</div>
</div></section>
