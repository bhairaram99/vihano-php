<section class="vo-section"><div class="vo-container"><h2>{{ $data['heading'] ?? '' }}</h2><div class="vo-feature-grid">
    <article><x-home-icon name="pin" /><h3>Visit our office</h3><p>{{ $site['contact_address'] ?? '' }}</p><p>{{ $site['office_hours'] ?? '' }}</p></article>
    <article><x-home-icon name="phone" /><h3>Give us a call</h3>@foreach(['contact_phone_1', 'contact_phone_2'] as $key)<p><a href="tel:{{ preg_replace('/[^+0-9]/', '', $site[$key] ?? '') }}">{{ $site[$key] ?? '' }}</a></p>@endforeach</article>
    <article><x-home-icon name="chat" /><h3>Send us an email</h3><p><a href="mailto:{{ $site['contact_email'] ?? '' }}">{{ $site['contact_email'] ?? '' }}</a></p></article>
</div></div></section>
