<section class="vo-country-section"><div class="vo-container"><p class="vo-eyebrow">GET YOUR NEXT STEP READY</p><h2>{{ $data['heading'] ?? '' }}</h2>
    <ul class="vo-country-documents">@foreach(($data['items'] ?? []) as $item)<li><x-home-icon name="book" /><span>{{ $item['title'] }}</span><span class="vo-country-document-check" aria-hidden="true">✓</span></li>@endforeach</ul>
</div></section>
