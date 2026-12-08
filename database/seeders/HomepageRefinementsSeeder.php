<?php

namespace Database\Seeders;

use App\Models\{Page, PageRevision, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomepageRefinementsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (SiteSetting::where('key', 'homepage_refinements_v1')->exists()) return;
            $page = Page::where('slug', 'home')->first();
            if (!$page || !isset($page->content_json['blocks'])) return;
            $page->load(['seo', 'sections']);
            $content = $page->content_json;
            $services = collect(require database_path('content/home-services.php'))->keyBy('url');
            foreach ($content['blocks'] as &$block) {
                if ($block['type'] === 'pathways') {
                    foreach ($block['data']['items'] as &$item) {
                        if (($item['url'] ?? '') === '/knowledge-center') $item['image'] = 'assets/home/hero/pathway-knowledge-centre.webp';
                    }
                    unset($item);
                }
                if (in_array($block['type'], ['cards', 'home_services'], true) && collect($block['data']['items'] ?? [])->contains(fn ($item) => $services->has($item['url'] ?? ''))) {
                    $savedItems = collect($block['data']['items'])->keyBy('url');
                    $items = [];
                    foreach ($services as $url => $definition) {
                        if (!$savedItems->has($url)) continue;
                        $items[] = array_replace($savedItems->get($url), $definition);
                    }
                    foreach ($savedItems as $url => $item) if (!$services->has($url)) $items[] = $item;
                    $block['type'] = 'home_services';
                    if (($block['data']['heading'] ?? '') === 'A world of support. All in one place.') $block['data']['heading'] = 'Comprehensive Study Abroad Services';
                    $block['data']['heading_accent'] = 'Study Abroad Services';
                    $block['data']['items'] = $items;
                }
                if ($block['type'] === 'consultation') {
                    $block['data'] += [
                        'contact_location' => 'Visit our Gandhinagar centre. Start your next chapter.',
                        'contact_steps' => [
                            ['title' => 'Share your ambition', 'description' => 'Tell us about your goals, preferred country, and course.'],
                            ['title' => 'Explore your options', 'description' => 'Discuss universities, preparation, and a plan with our team.'],
                            ['title' => 'Take your next step', 'description' => 'Move forward with personal guidance for your study abroad journey.'],
                        ],
                    ];
                }
                if (in_array($block['type'], ['reviews', 'country_reviews'], true)) {
                    $block['type'] = 'country_reviews';
                    $reviews = collect($block['data']['items'] ?? []);
                    $names = $reviews->map(fn ($review) => mb_strtolower(trim($review['name'])))->all();
                    foreach (require database_path('content/coaching-reviews.php') as $review) {
                        if (!in_array(mb_strtolower(trim($review['name'])), $names, true)) $reviews->push($review);
                    }
                    $block['data']['items'] = $reviews->values()->all();
                }
            }
            unset($block);
            if ($content !== $page->content_json) {
                PageRevision::create(['page_id' => $page->id, 'user_id' => null, 'title' => 'Before homepage visual refinements', 'snapshot' => ['page' => $page->toArray(), 'seo' => $page->seo?->toArray(), 'sections' => $page->sections->toArray()], 'created_at' => now()]);
                $page->update(['content_json' => $content]);
            }
            SiteSetting::create(['key' => 'homepage_refinements_v1', 'value' => '1', 'group' => 'system', 'type' => 'text']);
        });
        SiteSetting::clearCache();
    }
}
