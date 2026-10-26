<?php

namespace Database\Seeders;

use App\Models\{Page, PageRevision, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicePagesSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $definitions = require database_path('content/services.php');
            $block = fn ($type, $data) => ['type' => $type, 'enabled' => true, 'data' => $data];
            $reviews = $block('country_reviews', [
                'heading' => 'The Ones Who Truly Believed in Us!',
                'description' => 'Vihaan Overseas Pvt. Ltd. - Overseas Education Consultants, IELTS & PTE Classes in Gandhinagar | USA, Canada, UK & More',
                'items' => require database_path('content/coaching-reviews.php'),
            ]);
            $stats = $block('stats', ['items' => [
                ['setting' => 'stat_visa_approvals', 'label' => 'Visa Approvals'],
                ['setting' => 'stat_years_experience', 'label' => 'Years of Experience'],
                ['setting' => 'stat_students_counseled', 'label' => 'Students Success'],
                ['setting' => 'stat_success_rate', 'label' => 'Success Rate'],
            ]]);

            // Independent markers let later content updates preserve earlier saved edits.
            $batches = [
                'service_pages_design_v1' => ['career-counseling', 'student-accommodation', 'pre-departure-support'],
                'service_pages_content_v2' => ['health-insurance', 'visa-guidance', 'university-admission', 'education-loan'],
            ];
            foreach ($batches as $marker => $slugs) {
                if (SiteSetting::where('key', $marker)->exists()) continue;
                foreach ($slugs as $slug) {
                    $page = Page::where('slug', 'services/'.$slug)->first();
                    if (!$page) continue;
                    $page->load(['seo', 'sections']);
                    PageRevision::create([
                        'page_id' => $page->id, 'user_id' => null, 'title' => 'Before service page redesign',
                        'snapshot' => ['page' => $page->toArray(), 'seo' => $page->seo?->toArray(), 'sections' => $page->sections->toArray()], 'created_at' => now(),
                    ]);
                    $d = $definitions[$slug];
                    $contactUrl = '/contact-us#consultation-form';
                    $blocks = [
                        $block('service_hero', ['label' => $d['title'], 'heading' => $d['hero_heading'], 'description' => $d['description'], 'image' => $d['hero_image'], 'image_alt' => $d['image_alt'], 'button_text' => $d['button_text'], 'button_url' => $contactUrl]),
                        $block('service_intro', ['eyebrow' => $d['title'].' Service', 'heading' => $d['intro_heading'], 'subheading' => $d['intro_subheading'], 'paragraphs' => $d['paragraphs'], 'image' => $d['hero_image'], 'image_alt' => $d['image_alt']]),
                        $stats,
                        $block('service_options', ['heading' => $d['options_heading'], 'items' => $d['options']]),
                        $reviews,
                        $block('service_cta', ['heading' => $d['cta_heading'], 'button_text' => $d['cta_button'], 'button_url' => $contactUrl]),
                    ];
                    $content = array_replace($page->content_json ?? [], ['blocks' => $blocks]);
                    $page->seo()->updateOrCreate([], ['seo_title' => $d['title'].' | Vihaan Overseas, Gandhinagar', 'meta_description' => $d['description']]);
                    $page->update(['template' => 'managed', 'content_json' => $content]);
                }
                SiteSetting::create(['key' => $marker, 'value' => '1', 'group' => 'system', 'type' => 'text']);
            }
        });
        SiteSetting::clearCache();
    }
}
