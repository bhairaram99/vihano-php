<section class="vo-country-section"><div class="vo-container vo-country-facts-grid">
    <div class="vo-country-facts-art"><img src="{{ \App\Services\Website::image($data['image'] ?? '') }}" alt="A student ready for her study abroad journey" width="1080" height="1080" loading="lazy"><div class="vo-country-facts-caption"><x-home-icon name="graduate" /><span>Limitless learning.<br><strong>A world of possibilities.</strong></span></div></div>
    <div><p class="vo-eyebrow">A LITTLE INSPIRATION</p><h2>{{ $data['heading'] ?? '' }}</h2>
        <ul class="vo-country-facts">@foreach(($data['items'] ?? []) as $item)<li><span class="vo-country-fact-icon"><x-home-icon :name="['bank', 'graduate', 'globe', 'book', 'shield'][$loop->index % 5]" /></span><span>{{ $item['title'] }}</span></li>@endforeach</ul>
    </div>
</div></section>
