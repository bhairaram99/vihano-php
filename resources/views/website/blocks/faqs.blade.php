<section class="vo-section"><div class="vo-container vo-faq-grid"><div><p class="vo-eyebrow">KNOWLEDGE CENTER</p><h2>{{ $data['heading'] ?? '' }}</h2><p>{{ $data['description'] ?? '' }}</p></div><div class="vo-faq-list">
@foreach(($data['items'] ?? []) as $item)<details class="vo-faq"><summary><span class="vo-faq-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span>{{ $item['question'] }}</span><span class="vo-faq-toggle" aria-hidden="true"></span></summary><p>{{ $item['answer'] }}</p></details>@endforeach
</div></div></section>
