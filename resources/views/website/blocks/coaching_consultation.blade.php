<section class="vc-contact">
    <div class="vo-container">
        <div class="vc-contact-grid">
            <div class="vc-contact-copy">
                <span class="vc-contact-badge"><x-home-icon name="graduate" /> YOUR NEXT CHAPTER STARTS HERE</span>
                <h2>{{ $data['heading'] ?? '' }}</h2>
                <p>{{ $data['description'] ?? '' }}</p>
                <ol class="vc-contact-steps">
                    @foreach(($data['contact_steps'] ?? [['title' => 'Tell us your goal', 'description' => 'Share your target score and preferred schedule.'], ['title' => 'Meet your mentor', 'description' => 'Explore your level and the right learning plan.'], ['title' => 'Try a free demo', 'description' => 'Experience our approach before choosing your batch.']]) as $step)
                        <li><span>0{{ $loop->iteration }}</span><div><h3>{{ $step['title'] }}</h3><p>{{ $step['description'] }}</p></div></li>
                    @endforeach
                </ol>
                <div class="vc-contact-links">
                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', $site['contact_phone_1'] ?? '') }}"><x-home-icon name="phone" /><span><small>LET’S TALK</small>{{ $site['contact_phone_1'] ?? '' }}</span></a>
                    <a href="mailto:{{ $site['contact_email'] ?? '' }}"><x-home-icon name="chat" /><span><small>WRITE TO US</small>{{ $site['contact_email'] ?? '' }}</span></a>
                </div>
                <p class="vc-contact-location"><x-home-icon name="pin" /> {{ $data['contact_location'] ?? 'In-person coaching at our Gandhinagar centre' }}</p>
            </div>
            <div class="vo-form-shell vc-contact-form">
                <x-consultation-form :captcha="$captcha" :title="$data['form_title'] ?? 'Book a Free Demo'" :subtitle="$data['form_subtitle'] ?? ''" :buttonText="$data['button_text'] ?? 'Send a message'" :preferredCountry="$data['preferred_country'] ?? ''" />
            </div>
        </div>
    </div>
</section>
