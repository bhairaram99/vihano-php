<section class="vo-country-section vo-country-scholarships"><div class="vo-container">
    <h2>{{ $data['heading'] ?? '' }}</h2><ul class="vo-country-scholarship-list">@foreach(($data['items'] ?? []) as $item)<li><x-home-icon name="graduate" /><span>{{ $item['title'] }}</span></li>@endforeach</ul>
</div></section>
