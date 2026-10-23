<?php

namespace Database\Seeders;

use App\Models\{NavigationMenuItem, Page, PageRevision, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoachingPagesSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (SiteSetting::where('key', 'coaching_pages_v2')->exists()) return;
            $definitions = require database_path('content/coaching.php');
            $website = require database_path('content/website.php');
            $homeBlocks = $website['pages']['home']['content']['blocks'];
            $shared = array_values(array_filter($homeBlocks, fn ($b) => in_array($b['type'], ['stats', 'reviews'])));
            foreach ($shared as &$block) {
                if ($block['type'] === 'reviews') {
                    $block['type'] = 'country_reviews';
                    $block['data']['items'] = require database_path('content/coaching-reviews.php');
                }
                if ($block['type'] === 'stats') {
                    foreach ($block['data']['items'] as &$stat) {
                        if (($stat['setting'] ?? '') === 'stat_students_counseled') $stat['label'] = 'Students Success';
                    }
                    unset($stat);
                }
            }
            unset($block);
            foreach ($definitions as $key => $data) {
                $slug = 'coaching/offline/'.$key;
                $page = Page::firstOrCreate(['slug' => $slug], ['title' => $data['exam'].' Classes', 'template' => 'managed', 'status' => 'published', 'published_at' => now()]);
                if (!$page->wasRecentlyCreated) {
                    $page->load(['seo', 'sections']);
                    PageRevision::create(['page_id' => $page->id, 'user_id' => null, 'title' => 'Before coaching page redesign', 'snapshot' => ['page' => $page->toArray(), 'seo' => $page->seo?->toArray(), 'sections' => $page->sections->toArray()], 'created_at' => now()]);
                }
                $blocks = array_merge([['type' => 'coaching_detail', 'enabled' => true, 'data' => $data]], $shared, [
                    ['type' => 'country_videos', 'enabled' => true, 'data' => [
                        'eyebrow' => 'LEARN FROM OUR COMMUNITY', 'heading' => $data['exam'].' tips & student stories',
                        'items' => array_map(fn ($title) => ['title' => $title, 'url' => '', 'image' => 'assets/home/Vihaan-IELTS-and-PTE-Coaching.webp'], $key === 'ielts'
                            ? ['IELTS Writing Tips From Our Faculty', 'Advanced Tips & Tricks for IELTS', 'Master the IELTS with Vihaan Overseas']
                            : ['Top IELTS and PTE Coaching Centre', 'Student Testimonial | Bhumi Trivedi', 'Student Testimonial | Ruchi Gadhvi']),
                    ]],
                    ['type' => 'consultation', 'enabled' => true, 'data' => ['heading' => $data['form_heading'], 'description' => 'Visit our Gandhinagar centre. Let’s build a plan for your target score.', 'form_title' => 'Book a Free Demo', 'form_subtitle' => 'Tell us about your goals and preferred batch.', 'button_text' => 'Send a message']],
                ]);
                $page->update(['template' => 'managed', 'content_json' => ['blocks' => $blocks]]);
                $page->seo()->updateOrCreate([], ['seo_title' => $data['title'].' | Vihaan Overseas', 'meta_description' => $data['description'], 'robots_index' => true, 'robots_follow' => true, 'sitemap_include' => true]);
            }
            NavigationMenuItem::where('url', 'like', '/coaching/online%')->update(['url' => 'https://coaching.vihaaneducation.com/']);
            SiteSetting::create(['key' => 'coaching_pages_v2', 'value' => '1', 'group' => 'system', 'type' => 'text']);
        });
        SiteSetting::clearCache();
    }
}
