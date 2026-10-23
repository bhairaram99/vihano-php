<section class="vs-section"><div class="vo-container"><div class="vs-heading"><p class="vo-eyebrow">YOUR FIRST STEP IS SIMPLE</p><h2>{{ $data['heading'] }}</h2></div><ol class="vs-enrollment">
    @foreach($data['items'] as $item)<li><span class="vs-step-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><x-home-icon :name="$item['icon']" /><div><h3>{{ $item['title'] }}</h3><p>{{ $item['description'] }}</p></div></li>@endforeach
</ol></div></section>
