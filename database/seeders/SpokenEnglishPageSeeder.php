<?php

namespace Database\Seeders;

use App\Models\{Page, PageRevision, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpokenEnglishPageSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (SiteSetting::where('key', 'spoken_english_page_v1')->exists()) return;
            $page = Page::firstOrCreate(['slug' => 'coaching/offline/spoken-english'], [
                'title' => 'Spoken English Classes', 'template' => 'managed', 'status' => 'published', 'published_at' => now(),
            ]);
            if (!$page->wasRecentlyCreated) {
                $page->load(['seo', 'sections']);
                PageRevision::create(['page_id' => $page->id, 'user_id' => null, 'title' => 'Before Spoken English page redesign', 'snapshot' => ['page' => $page->toArray(), 'seo' => $page->seo?->toArray(), 'sections' => $page->sections->toArray()], 'created_at' => now()]);
            }
            $page->update(['template' => 'managed', 'content_json' => require database_path('content/spoken-english.php')]);
            $page->seo()->updateOrCreate([], [
                'seo_title' => 'Certified Spoken English Classes in Gandhinagar | Vihaan Overseas',
                'meta_description' => 'Speak clearly, confidently, and correctly with our 3-month Spoken English course in Gandhinagar. Small batches, interactive practice, and personal guidance. Book a demo.',
                'robots_index' => true, 'robots_follow' => true, 'sitemap_include' => true,
            ]);
            SiteSetting::create(['key' => 'spoken_english_page_v1', 'value' => '1', 'group' => 'system', 'type' => 'text']);
        });
        SiteSetting::clearCache();
    }
}
