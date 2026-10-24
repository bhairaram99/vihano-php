@if($page->slug === 'home')
    @include('website.blocks.coaching_consultation')
@elseif(str_starts_with($page->slug, 'services/'))
    @include('website.blocks.coaching_consultation', ['data' => array_replace([
        'contact_location' => 'Study abroad guidance at our Gandhinagar centre',
        'contact_steps' => [
            ['title' => 'Share your plans', 'description' => 'Tell us about your destination, timeline, and questions.'],
            ['title' => 'Talk through your options', 'description' => 'Discuss the support you need with our team.'],
            ['title' => 'Plan your next step', 'description' => 'Prepare for the next stage of your study abroad journey.'],
        ],
    ], $data)])
@elseif(collect($page->content_json['blocks'] ?? [])->whereIn('type', ['coaching_detail', 'spoken_hero', 'medical_hero', 'knowledge_document'])->isNotEmpty())
    @include('website.blocks.coaching_consultation')
@else
<section class="vo-section vo-consultation"><div class="vo-container vo-consultation-grid">
    <div class="vo-consultation-copy"><p class="vo-eyebrow">{{ $site['counselling_label'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2><p>{{ $data['description'] ?? '' }}</p>
        <div class="vo-consultation-call"><x-home-icon name="phone" /><div><a href="tel:{{ preg_replace('/[^+0-9]/', '', $site['contact_phone_1'] ?? '') }}">{{ $site['contact_phone_1'] ?? '' }}</a><a href="mailto:{{ $site['contact_email'] ?? '' }}">{{ $site['contact_email'] ?? '' }}</a></div></div>
    </div>
    <div class="vo-form-shell"><x-consultation-form :captcha="$captcha" :title="$data['form_title'] ?? ''" :subtitle="$data['form_subtitle'] ?? ''" :buttonText="$data['button_text'] ?? 'Send enquiry'" :preferredCountry="$page->content_json['country'] ?? ''" /></div>
</div></section>
@endif
