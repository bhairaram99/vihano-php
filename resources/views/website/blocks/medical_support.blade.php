<section class="vm-support"><div class="vo-container"><div class="vm-section-heading"><p class="vo-eyebrow">GUIDANCE AT EVERY STEP</p><h2>{{ $data['heading'] }}</h2></div><div class="vm-support-grid">
    @foreach($data['items'] as $item)<article><img src="{{ \App\Services\Website::image($item['image']) }}" alt="" width="64" height="64" loading="lazy"><h3>{{ $item['title'] }}</h3></article>@endforeach
</div></div></section>
