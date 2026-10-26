<section class="vh-services"><div class="vo-container">
    <div class="vh-services-heading">@if(!empty($data['eyebrow']))<p class="vo-eyebrow">{{ $data['eyebrow'] }}</p>@endif
        @php($accent = $data['heading_accent'] ?? '')
        <h2>@if($accent !== '' && str_ends_with($data['heading'], $accent)){{ mb_substr($data['heading'], 0, mb_strlen($data['heading']) - mb_strlen($accent)) }}<span>{{ $accent }}</span>@else{{ $data['heading'] }}@endif</h2>
    </div>
    <div class="vh-services-grid">@foreach($data['items'] ?? [] as $item)
        <a class="vh-service" href="{{ \App\Services\Website::url($item['url']) }}">
            @if(!empty($item['image']))<img src="{{ \App\Services\Website::image($item['image']) }}" alt="" width="88" height="88" loading="lazy">@else<x-home-icon :name="$item['icon'] ?? 'shield'" />@endif
            <h3>{{ $item['title'] }}</h3><span class="vh-service-arrow" aria-hidden="true"><x-home-icon /></span>
        </a>
    @endforeach</div>
</div></section>
