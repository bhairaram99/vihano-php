<section class="vo-section vo-feature-section"><div class="vo-container"><h2>{{ $data['heading'] ?? '' }}</h2><div class="vo-feature-grid">
@foreach(($data['items'] ?? []) as $item)<article><span class="vo-feature-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $item['title'] ?? '' }}</h3><p>{{ $item['description'] ?? '' }}</p></article>@endforeach
</div></div></section>
