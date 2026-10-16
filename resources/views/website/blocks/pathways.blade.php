<div class="vo-container vo-pathways" aria-label="Explore your next step">
@foreach(($data['items'] ?? []) as $item)
    <a href="{{ \App\Services\Website::url($item['url'] ?? '') }}" class="vo-pathway {{ empty($item['image']) ? 'vo-pathway-knowledge' : 'vo-pathway-image' }}">
    @if(!empty($item['image']))<img src="{{ \App\Services\Website::image($item['image']) }}" alt="{{ $item['title'] }}" width="600" height="480">
    @else<div class="vo-pathway-book"><x-home-icon name="book" /></div><span class="vo-pathway-label">{{ $item['title'] }}</span><span class="vo-pathway-arrow">↗</span>@endif
    </a>
@endforeach
</div>
