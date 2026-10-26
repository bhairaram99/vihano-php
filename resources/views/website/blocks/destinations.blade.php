@if(count($data['items'] ?? []))
<section class="vo-destinations" x-data="{ page: 0, total: {{ count($data['items']) }}, visible: window.innerWidth < 720 ? 1 : 2, move(step) { const last = Math.max(0, this.total - this.visible); this.page = (this.page + step + last + 1) % (last + 1) } }" @resize.window.debounce="visible = window.innerWidth < 720 ? 1 : 2; page = Math.min(page, Math.max(0,total - visible))">
<div class="vo-container vo-destination-grid">
    <div class="vo-destination-intro"><p class="vo-eyebrow vo-eyebrow-light">{{ $data['eyebrow'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2>@if(!empty($data['description']))<p>{{ $data['description'] }}</p>@endif
        <div class="vo-carousel-controls"><button type="button" @click="move(-1)" aria-label="Previous destinations">←</button><button type="button" @click="move(1)" aria-label="Next destinations">→</button><span aria-live="polite" x-text="String(page + 1).padStart(2, '0') + ' / ' + total"></span></div>
    </div>
    <div class="vo-destination-window"><div class="vo-destination-track" :style="'transform: translateX(calc(-' + page + ' * (100% + 20px) / ' + visible + '))'">
    @foreach($data['items'] as $item)
        <a class="vo-destination-card" href="{{ \App\Services\Website::url($item['url'] ?? '') }}" :tabindex="{{ $loop->index }} >= page && {{ $loop->index }} < page + visible ? 0 : -1" :aria-hidden="!({{ $loop->index }} >= page && {{ $loop->index }} < page + visible)">
            <div class="vo-destination-photo"><img src="{{ \App\Services\Website::image($item['image'] ?? '') }}" alt="{{ $item['title'] }}" width="700" height="700" loading="lazy"></div>
            <div class="vo-destination-label"><div><h3>{{ $item['title'] }}</h3>@if(!empty($item['description']))<p>{{ $item['description'] }}</p>@endif</div><span>↗</span></div>
        </a>
    @endforeach
    </div></div>
</div></section>
@endif
