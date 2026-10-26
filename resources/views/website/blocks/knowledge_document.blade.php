<nav class="vc-breadcrumb" aria-label="Breadcrumb"><div class="vo-container"><a href="{{ route('home') }}">Home</a> / <a href="{{ url('/knowledge-center') }}">Knowledge Center</a> / <span aria-current="page">{{ $data['label'] }}</span></div></nav>
<section class="vk-document"><div class="vo-container">
    <div class="vk-document-grid">
        <div class="vk-document-copy"><p class="vo-eyebrow">APPLICATION DOCUMENTS · {{ $data['code'] }}</p><h1>{{ $data['title'] }}</h1>
            @foreach($data['paragraphs'] as $paragraph)<p>{{ $paragraph }}</p>@endforeach
            <div class="vk-document-actions"><a class="vo-button" href="{{ \App\Services\Website::url($data['button_url']) }}">{{ $data['button_text'] }} <x-home-icon /></a><a class="vo-text-link" href="#document-sample" @click="document.getElementById('document-sample').open = true">View sample <span aria-hidden="true">↓</span></a></div>
        </div>
        <div class="vk-document-visual"><img src="{{ \App\Services\Website::image($data['image']) }}" alt="{{ $data['image_alt'] }}" width="1024" height="1024" fetchpriority="high"><div class="vk-image-caption"><span><x-home-icon name="document" /></span><div><strong>{{ $data['code'] }} guidance</strong><p>Your application. Thoughtfully prepared.</p></div></div></div>
    </div>
    <details id="document-sample" class="vk-sample"><summary><span class="vk-sample-icon"><x-home-icon name="document" /></span><span><small>ILLUSTRATIVE FORMAT</small><h2>{{ $data['sample_heading'] }}</h2></span><span class="vk-sample-toggle" aria-hidden="true">+</span></summary><div class="vk-sample-content"><p class="vk-sample-note">{{ $data['sample_note'] }}</p><div class="vk-sample-paper">@foreach($data['sample_lines'] as $line)<p>{{ $line }}</p>@endforeach</div></div></details>
</div></section>
