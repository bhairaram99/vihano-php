<section class="vo-country-section vo-country-admissions"><div class="vo-container">
    <p class="vo-eyebrow">{{ $data['eyebrow'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2>
    <ol class="vo-country-steps">@foreach(($data['items'] ?? []) as $item)<li><span class="vo-country-step-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $item['title'] }}</h3><p>{{ $item['description'] ?? '' }}</p></div><x-home-icon :name="['passport', 'book', 'graduate', 'book', 'bank', 'chat', 'shield'][$loop->index % 7]" /></li>@endforeach</ol>
</div></section>
