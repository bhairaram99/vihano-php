<section class="vs-section"><div class="vo-container"><div class="vs-heading"><p class="vo-eyebrow">LEARNING THAT FITS YOUR LIFE</p><h2>{{ $data['heading'] }}</h2></div>
    <div class="vs-features">@foreach($data['items'] as $item)<article><span class="vs-icon"><x-home-icon :name="$item['icon']" /></span><div><h3>{{ $item['title'] }}</h3><p>{{ $item['description'] }}</p></div></article>@endforeach</div>
</div></section>
