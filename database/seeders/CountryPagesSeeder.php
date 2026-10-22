<?php

namespace Database\Seeders;

use App\Models\{Page, PageRevision, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountryPagesSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $definitions = require database_path('content/countries.php');
            $batches = [
                'country_pages_design_v1' => ['study-abroad/usa', 'study-abroad/australia', 'study-abroad/poland'],
                'country_pages_design_v2' => ['study-abroad/canada', 'study-abroad/new-zealand', 'study-abroad/germany', 'study-abroad/uk'],
                'country_pages_design_v3' => ['study-abroad/france', 'study-abroad/malta', 'study-abroad/ireland', 'study-abroad/finland'],
            ];
            foreach ($batches as $marker => $slugs) {
                if (SiteSetting::where('key', $marker)->exists()) continue;
                foreach ($slugs as $slug) {
                    $this->upgradePage($slug, $definitions[$slug]);
                }
                SiteSetting::create(['group' => 'system', 'key' => $marker, 'value' => '1', 'type' => 'text']);
            }
        });
        SiteSetting::clearCache();
    }

    private function upgradePage(string $slug, array $definition): void
    {
        $page = Page::firstOrCreate(['slug' => $slug], [
            'title' => $definition['title'], 'template' => 'managed',
            'status' => 'published', 'published_at' => now(),
        ]);
        if ($page->content_json !== $definition['content']) {
            if (!$page->wasRecentlyCreated) {
                $page->load(['seo', 'sections']);
                PageRevision::create([
                    'page_id' => $page->id, 'user_id' => null,
                    'title' => 'Before country page redesign',
                    'snapshot' => ['page' => $page->toArray(), 'seo' => $page->seo?->toArray(), 'sections' => $page->sections->toArray()],
                    'created_at' => now(),
                ]);
            }
            $page->update(['template' => 'managed', 'content_json' => $definition['content']]);
        }
        $page->seo()->firstOrCreate([], [
            'seo_title' => $definition['title'].' | Vihaan Overseas',
            'meta_description' => 'Explore universities, courses, tuition fees and intakes for '.$definition['title'].' with Vihaan Overseas, Gandhinagar.',
            'robots_index' => true, 'robots_follow' => true, 'sitemap_include' => true,
        ]);
    }
}
