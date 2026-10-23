@if(collect($page->content_json['blocks'] ?? [])->whereIn('type', ['coaching_detail', 'spoken_hero', 'medical_hero'])->isNotEmpty())
    @include('website.blocks.coaching_consultation')
@else
<section class="vo-section vo-consultation"><div class="vo-container vo-consultation-grid">
    <div class="vo-consultation-copy"><p class="vo-eyebrow">{{ $site['counselling_label'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2><p>{{ $data['description'] ?? '' }}</p>
        <div class="vo-consultation-call"><x-home-icon name="phone" /><div><a href="tel:{{ preg_replace('/[^+0-9]/', '', $site['contact_phone_1'] ?? '') }}">{{ $site['contact_phone_1'] ?? '' }}</a><a href="mailto:{{ $site['contact_email'] ?? '' }}">{{ $site['contact_email'] ?? '' }}</a></div></div>
    </div>
    <div class="vo-form-shell"><x-consultation-form :captcha="$captcha" :title="$data['form_title'] ?? ''" :subtitle="$data['form_subtitle'] ?? ''" :buttonText="$data['button_text'] ?? 'Send enquiry'" :preferredCountry="$page->content_json['country'] ?? ''" /></div>
</div></section>
@endif
