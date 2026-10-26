<section class="vo-coaching"><div class="vo-container vo-coaching-grid"><div>
    <p class="vo-eyebrow vo-eyebrow-light">{{ $data['eyebrow'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2>@if(!empty($data['description']))<p class="vo-coaching-description">{{ $data['description'] }}</p>@endif
    <div class="vo-coaching-courses">@foreach(($data['courses'] ?? []) as $course)<div><h3>{{ $course['title'] }}</h3><ul>@foreach(($course['items'] ?? []) as $item)<li>{{ $item }}</li>@endforeach</ul></div>@endforeach</div>
    <a class="vo-button vo-button-white" href="{{ \App\Services\Website::url($data['button_url'] ?? '') }}">{{ $data['button_text'] ?? '' }}<x-home-icon /></a>
</div><div class="vo-coaching-visual"><img src="{{ \App\Services\Website::image($data['image'] ?? '') }}" alt="{{ $data['heading'] ?? '' }}" width="600" height="480" loading="lazy"></div></div></section>
