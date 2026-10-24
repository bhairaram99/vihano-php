<section class="vk-stats"><div class="vo-container"><p class="vo-eyebrow">A LITTLE GUIDANCE. A WORLD OF POSSIBILITIES.</p><h2>{{ $data['heading'] }}</h2><div class="vk-stats-grid">
    @foreach($data['items'] as $item)<article><img src="{{ \App\Services\Website::image($item['image']) }}" alt="" width="42" height="42" loading="lazy"><strong>{{ $item['number'] }}</strong><span>{{ $item['label'] }}</span></article>@endforeach
</div></div></section>
