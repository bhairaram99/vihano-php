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
            if (SiteSetting::where('key', 'country_pages_design_v1')->exists()) return;

            foreach (require database_path('content/countries.php') as $slug => $definition) {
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
            SiteSetting::create(['group' => 'system', 'key' => 'country_pages_design_v1', 'value' => '1', 'type' => 'text']);
        });
        SiteSetting::clearCache();
    }
}
