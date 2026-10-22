<section class="vo-country-cta {{ !empty($data['image']) ? 'vo-country-cta-photo' : '' }}">
    @if(!empty($data['image']))<img class="vo-country-cta-background" src="{{ \App\Services\Website::image($data['image']) }}" alt="" loading="lazy" width="1400" height="500">@endif
    <div class="vo-container"><div>@if(!empty($data['eyebrow']))<p class="vo-eyebrow">{{ $data['eyebrow'] }}</p>@endif<h2>{{ $data['heading'] ?? '' }}</h2></div><a class="vo-button" href="{{ \App\Services\Website::url($data['button_url'] ?? '#consultation-form') }}">{{ $data['button_text'] ?? '' }}<x-home-icon /></a></div>
</section>
