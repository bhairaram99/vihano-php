<section class="vm-destinations"><div class="vo-container"><div class="vm-section-heading"><p class="vo-eyebrow">{{ $data['eyebrow'] }}</p><h2>{{ $data['heading'] }}</h2></div>
    <div class="vm-destination-list">@foreach($data['items'] as $item)<article class="vm-destination">
        <div class="vm-destination-image"><img src="{{ \App\Services\Website::image($item['image']) }}" alt="{{ $item['country'] }} medical study destination" width="760" height="650" loading="lazy"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ $item['country'] }}</span></div>
        <div class="vm-destination-copy"><p class="vm-destination-kicker">STUDY MBBS IN {{ strtoupper($item['country']) }}</p><h3>{{ $item['title'] }}</h3><p>{{ $item['description'] }}</p><ul>@foreach($item['benefits'] as $benefit)<li><x-home-icon name="shield" /><span>{{ $benefit }}</span></li>@endforeach</ul><a class="vm-destination-link" href="#consultation-form">Explore your options <x-home-icon /></a></div>
    </article>@endforeach</div>
</div></section>
