<?php

namespace Database\Seeders;

use App\Models\{NavigationMenu, NavigationMenuItem, Page, PageRevision, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WebsiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $definition = require database_path('content/website.php');

        DB::transaction(function () use ($definition) {
            foreach ($definition['pages'] as $slug => $definitionPage) {
                $page = Page::firstOrCreate(['slug' => $slug], [
                    'title' => $definitionPage['title'], 'template' => 'managed',
                    'status' => 'published', 'published_at' => now(),
                ]);

                // Migrate legacy presentation once, keeping an administrator-restorable snapshot.
                if (!isset($page->content_json['blocks'])) {
                    if (!$page->wasRecentlyCreated) {
                        $page->load(['seo', 'sections']);
                        PageRevision::create([
                            'page_id' => $page->id, 'user_id' => null,
                            'title' => 'Before database-driven website upgrade',
                            'snapshot' => ['page' => $page->toArray(), 'seo' => $page->seo?->toArray(), 'sections' => $page->sections->toArray()],
                            'created_at' => now(),
                        ]);
                    }
                    $page->update(['template' => 'managed', 'content_json' => array_merge($page->content_json ?? [], $definitionPage['content'])]);
                }
                $seoDefaults = $definitionPage['seo'] ?? [];
                $page->seo()->firstOrCreate([], [
                    'seo_title' => $seoDefaults['seo_title'] ?? ($definitionPage['title'].' | Vihaan Overseas'),
                    'meta_description' => $seoDefaults['meta_description'] ?? ($definitionPage['title'].' with personal guidance from Vihaan Overseas, Gandhinagar.'),
                    'robots_index' => $seoDefaults['robots_index'] ?? true,
                    'robots_follow' => $seoDefaults['robots_follow'] ?? true,
                    'sitemap_include' => $seoDefaults['sitemap_include'] ?? true,
                ]);
            }

            $defaults = [
                'general' => ['site_name' => 'Vihaan Overseas Pvt. Ltd.', 'site_tagline' => 'Your Flyover Friend For Study Abroad Journey', 'site_logo' => 'assets/Vihaan-Overseas-Logo___Secondary-scaled.png', 'site_logo_white' => 'assets/vihaan-logo-footer.png', 'founded_year' => '2013'],
                'contact' => ['contact_phone_1' => '+91 9898487038', 'contact_phone_2' => '+91 9898487058', 'contact_email' => 'info@vihaanoverseas.com', 'contact_address' => 'A-314, Pramukh Arcade, Nr. Reliance Cross Road, Kudasan, Gandhinagar - 382421, Gujarat, India', 'whatsapp_number' => '919898487038'],
                'social' => ['stat_visa_approvals' => '5200+', 'stat_years_experience' => '10+', 'stat_students_counseled' => '14200+', 'stat_success_rate' => '97%', 'stat_universities' => '760+', 'stat_students_enrolled' => '7400+', 'google_reviews_count' => '741 Google reviews', 'google_rating' => '4.9', 'google_reviews_url' => 'https://www.google.com/maps/search/?api=1&query=Vihaan+Overseas+Gandhinagar', 'instagram_url' => 'https://instagram.com/vihaanoverseas', 'facebook_url' => 'https://facebook.com/vihaanoverseas', 'youtube_url' => 'https://youtube.com/@vihaanoverseas', 'linkedin_url' => 'https://linkedin.com/company/vihaanoverseas'],
                'appearance' => ['nav_cta_text' => 'Inquire now', 'nav_cta_url' => '/contact-us#consultation-form', 'menu_image' => 'assets/home/Countries-megamenu-vihaan.png', 'counselling_label' => 'Book Your Free Counselling'],
                'scripts' => ['head_scripts' => '', 'body_scripts' => '', 'thank_you_scripts' => ''],
            ];
            foreach ($defaults as $group => $settings) {
                $type = $group === 'scripts' ? 'textarea' : 'text';
                foreach ($settings as $key => $value) {
                    SiteSetting::firstOrCreate(['key' => $key], compact('group', 'value', 'type'));
                }
            }
            foreach (['footer_destinations' => 'Study Abroad', 'footer_quick_links' => 'Quick Links', 'footer_services' => 'Services'] as $location => $heading) {
                SiteSetting::firstOrCreate(['key' => $location.'_heading'], ['group' => 'appearance', 'value' => $heading, 'type' => 'text']);
            }

            // Preserve existing menu configuration on subsequent runs.
            $footerDefinitions = [
                'footer_destinations' => ['Study Abroad', $definition['menu'][1]['children']],
                'footer_quick_links' => ['Quick Links', array_map(fn ($i) => ['title' => $i['title'], 'url' => $i['url']], $definition['menu'])],
                'footer_services' => ['Services', $definition['menu'][4]['children']],
            ];
            foreach ($footerDefinitions as $location => [$name, $items]) {
                $footer = NavigationMenu::firstOrCreate(compact('location'), compact('name'));
                if ($footer->wasRecentlyCreated) $this->writeMenu($footer, $items);
            }

            if (!SiteSetting::where('key', 'website_navigation_v2')->exists()) {
                $menu = NavigationMenu::firstOrCreate(['location' => 'header_main'], ['name' => 'Main Website Navigation']);
                $menu->allItems()->update(['is_active' => false]);
                $this->writeMenu($menu, $definition['menu']);
                SiteSetting::create(['key' => 'website_navigation_v2', 'value' => '1', 'group' => 'system', 'type' => 'text']);
            }
        });
        SiteSetting::clearCache();
        $this->call(CoachingPagesSeeder::class);
        $this->call(CoachingVisualsSeeder::class);
        $this->call(SpokenEnglishPageSeeder::class);
        $this->call(MedicalPageSeeder::class);
        $this->call(ServicePagesSeeder::class);
        $this->call(KnowledgeCenterSeeder::class);
        $this->call(HomepageRefinementsSeeder::class);
        $this->call(HomepageCopySeeder::class);
        $this->call(HeroPathwaysSeeder::class);
        $this->call(HomepageVisualsRefreshSeeder::class);
    }

    private function writeMenu(NavigationMenu $menu, array $items, ?int $parent = null): void
    {
        foreach ($items as $order => $definition) {
            $item = NavigationMenuItem::updateOrCreate(
                ['menu_id' => $menu->id, 'parent_id' => $parent, 'url' => $definition['url']],
                ['title' => $definition['title'], 'sort_order' => $order + 1, 'is_active' => true, 'target' => '_self'],
            );
            $this->writeMenu($menu, $definition['children'] ?? [], $item->id);
        }
    }
}
