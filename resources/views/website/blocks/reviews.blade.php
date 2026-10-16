<section class="vo-section vo-reviews"><div class="vo-container">
    <div class="vo-section-heading"><div><p class="vo-eyebrow">{{ $site['google_reviews_count'] ?? '' }}</p><h2>{{ $data['heading'] ?? '' }}</h2><p class="vo-review-description">{{ $data['description'] ?? '' }}</p></div><a class="vo-text-link" href="{{ \App\Services\Website::url($site['google_reviews_url'] ?? '') }}" target="_blank" rel="noopener noreferrer">Find us on Google <x-home-icon /></a></div>
    <div class="vo-database-reviews">
    @foreach(($data['items'] ?? []) as $review)
        <figure class="vo-review"><span class="vo-review-stars" aria-label="{{ min(5, max(0, (int) ($review['stars'] ?? 5))) }} out of 5 stars">{{ str_repeat('★', min(5, max(0, (int) ($review['stars'] ?? 5)))) }}</span><blockquote>{{ $review['review'] }}</blockquote><figcaption><span class="vo-avatar">{{ mb_substr($review['name'], 0, 1) }}</span><div><strong>{{ $review['name'] }}</strong><span>Student review</span></div><span class="vo-review-source" aria-hidden="true">G</span></figcaption></figure>
    @endforeach
    </div>
</div></section>
