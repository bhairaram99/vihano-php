<?php

namespace Database\Seeders;

use App\Models\{NavigationMenu, NavigationMenuItem, Page, PageRevision, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicalPageSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (SiteSetting::where('key', 'medical_page_v1')->exists()) return;
            $page = Page::firstOrCreate(['slug' => 'study-mbbs-abroad'], ['title' => 'Study MBBS Abroad', 'template' => 'managed', 'status' => 'published', 'published_at' => now()]);
            if (!$page->wasRecentlyCreated) {
                $page->load(['seo', 'sections']);
                PageRevision::create(['page_id' => $page->id, 'user_id' => null, 'title' => 'Before MBBS page redesign', 'snapshot' => ['page' => $page->toArray(), 'seo' => $page->seo?->toArray(), 'sections' => $page->sections->toArray()], 'created_at' => now()]);
            }
            $page->update(['title' => 'Study MBBS Abroad', 'template' => 'managed', 'content_json' => require database_path('content/medical.php')]);
            $page->seo()->updateOrCreate([], ['seo_title' => 'Study MBBS Abroad | Vihaan Overseas', 'meta_description' => 'Explore MBBS study options in Poland, Georgia, Kazakhstan, and Vietnam with personal guidance from Vihaan Overseas in Gandhinagar.', 'robots_index' => true, 'robots_follow' => true, 'sitemap_include' => true]);

            $menu = NavigationMenu::where('location', 'header_main')->first();
            if ($menu) {
                $medical = NavigationMenuItem::firstOrCreate(['menu_id' => $menu->id, 'parent_id' => null, 'url' => '/study-mbbs-abroad'], ['title' => 'Medical', 'sort_order' => 4, 'is_active' => true, 'target' => '_self']);
                NavigationMenuItem::where('parent_id', $medical->id)->update(['is_active' => false]);
                NavigationMenuItem::updateOrCreate(['menu_id' => $menu->id, 'parent_id' => $medical->id, 'url' => '/study-mbbs-abroad'], ['title' => 'Study MBBS Abroad', 'sort_order' => 1, 'is_active' => true, 'target' => '_self']);
            }
            SiteSetting::create(['key' => 'medical_page_v1', 'value' => '1', 'group' => 'system', 'type' => 'text']);
        });
        SiteSetting::clearCache();
    }
}
