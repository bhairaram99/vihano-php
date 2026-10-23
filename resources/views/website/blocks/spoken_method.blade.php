<section class="vs-method vs-section"><div class="vo-container"><div class="vs-heading"><p class="vo-eyebrow">FROM FIRST WORDS TO FLUENCY</p><h2>{{ $data['heading'] }}</h2></div><div class="vs-method-grid">
    <div class="vs-method-photo"><img src="{{ \App\Services\Website::image($data['image']) }}" alt="Interactive learning and personal feedback with a trainer" width="1024" height="1024" loading="lazy"><span>Practice today. Speak confidently tomorrow.</span></div>
    <ol class="vs-method-steps">@foreach($data['items'] as $item)<li><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $item['title'] }}</h3><p>{{ $item['description'] }}</p></div></li>@endforeach</ol>
</div></div></section>
