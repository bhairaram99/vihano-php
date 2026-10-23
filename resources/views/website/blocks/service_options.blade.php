<section class="vsv-options"><div class="vo-container">
    <div class="vsv-section-heading"><p class="vo-eyebrow">PERSONAL SUPPORT. PRACTICAL NEXT STEPS.</p><h2>{{ $data['heading'] ?? '' }}</h2></div>
    <div @class(['vsv-option-grid', 'vsv-option-grid-four' => count($data['items'] ?? []) === 4])>
        @foreach($data['items'] ?? [] as $item)<article class="vsv-option-card">
            <span class="vsv-option-icon">@if(!empty($item['image']))<img src="{{ \App\Services\Website::image($item['image']) }}" alt="" width="40" height="40" loading="lazy">@else<x-home-icon :name="$item['icon'] ?? 'shield'" />@endif</span>
            <h3>{{ $item['title'] }}</h3>
        </article>@endforeach
    </div>
</div></section>
