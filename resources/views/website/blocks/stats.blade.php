<section class="vo-stats" aria-label="Vihaan in numbers"><div class="vo-container vo-stats-grid">
@foreach(($data['items'] ?? []) as $item)
    <div class="vo-stat"><x-home-icon :name="$item['icon'] ?? 'globe'" /><div><strong>{{ $site[$item['setting'] ?? ''] ?? $item['number'] ?? '' }}</strong><span>{{ $item['label'] ?? '' }}</span></div></div>
@endforeach
</div></section>
