<section class="vo-country-courses" id="country-courses"><div class="vo-container">
    <p class="vo-eyebrow">FIND WHAT MOVES YOU</p><h2>{{ $data['heading'] ?? '' }}</h2>
    <ul class="vo-country-course-list">@foreach(($data['items'] ?? []) as $item)<li><x-home-icon name="graduate" /><span>{{ $item['title'] }}</span></li>@endforeach</ul>
    <div class="vo-country-course-help"><h3>{{ $data['subheading'] ?? 'Need a guide?' }}</h3><a href="tel:{{ preg_replace('/[^+0-9]/', '', $site['contact_phone_1'] ?? '') }}">{{ $data['button_text'] ?? 'Give us a call' }}<x-home-icon name="phone" /></a></div>
</div></section>
