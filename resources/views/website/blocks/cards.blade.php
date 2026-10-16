<section class="vo-section"><div class="vo-container">
    <div class="vo-section-heading"><div><p class="vo-eyebrow">{{ $data['eyebrow'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2></div><p>{{ $data['description'] ?? '' }}</p></div>
    <div class="vo-content-cards">
    @foreach(($data['items'] ?? []) as $item)
        <a class="vo-content-card" href="{{ \App\Services\Website::url($item['url'] ?? '') }}">
            @if(!empty($item['image']))<img class="vo-card-photo" src="{{ \App\Services\Website::image($item['image']) }}" alt="{{ $item['title'] }}" width="700" height="480" loading="lazy">@endif
            <div class="vo-card-content">@if(!empty($item['flag']))<img class="vo-card-flag" src="{{ \App\Services\Website::image($item['flag']) }}" alt="" width="40" height="27" loading="lazy">@else<x-home-icon :name="$item['icon'] ?? 'book'" />@endif<h3>{{ $item['title'] }}</h3><p>{{ $item['description'] ?? '' }}</p><span>Explore <x-home-icon /></span></div>
        </a>
    @endforeach
    </div>
</div></section>
