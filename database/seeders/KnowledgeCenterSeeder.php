<?php

namespace Database\Seeders;

use App\Models\{NavigationMenu, NavigationMenuItem, Page, PageRevision, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KnowledgeCenterSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (SiteSetting::where('key', 'knowledge_center_documents_v1')->exists()) return;
            $definitions = require database_path('content/knowledge-documents.php');
            $block = fn ($type, $data) => ['type' => $type, 'enabled' => true, 'data' => $data];
            $links = [['title' => 'Blogs', 'url' => '/blogs', 'icon' => 'book', 'description' => 'Explore study abroad guides and helpful resources.']];
            foreach ($definitions as $slug => $data) {
                $links[] = ['title' => $data['label'], 'url' => '/'.$slug, 'icon' => 'document', 'description' => $data['title'].' guidance and an illustrative sample format.'];
                $data += ['button_text' => 'Get Started', 'button_url' => '#consultation-form'];
                $this->savePage($slug, $data['title'], ['blocks' => [
                    $block('knowledge_document', $data),
                    $block('knowledge_stats', [
                        'heading' => 'Why Choose Vihaan Overseas for Your Study Abroad Journey?',
                        'items' => [
                            ['number' => '5200+', 'label' => 'Visa Approvals', 'image' => 'assets/data/university-1.png'],
                            ['number' => '11+', 'label' => 'Years of Experience', 'image' => 'assets/data/Experience.png'],
                            ['number' => '14200+', 'label' => 'Students Success', 'image' => 'assets/data/Students-Counseled.png'],
                            ['number' => '97%', 'label' => 'Success Rate', 'image' => 'assets/data/Success-rate.png'],
                        ],
                    ]),
                    $block('consultation', [
                        'heading' => 'Book Your Free Counselling',
                        'description' => 'Our dedicated team of counselors is ready to assist you promptly. Reach out today to book your free consultation.',
                        'form_title' => 'Book Your Free Counselling', 'form_subtitle' => 'Tell us about your plans and the documents you need help with.', 'button_text' => 'Send a message',
                        'contact_location' => 'Study abroad guidance at our Gandhinagar centre',
                        'contact_steps' => [
                            ['title' => 'Share your study plans', 'description' => 'Tell us about your preferred course, country, and intake.'],
                            ['title' => 'Discuss your documents', 'description' => 'Get guidance on the '.$data['code'].' and your application.'],
                            ['title' => 'Prepare your next step', 'description' => 'Plan your application with support from our team.'],
                        ],
                    ]),
                ]], 'Learn about the '.$data['title'].' and prepare your study abroad documents with Vihaan Overseas.');
            }

            $website = require database_path('content/website.php');
            $resources = collect($website['pages']['knowledge-center']['content']['blocks'])->firstWhere('type', 'cards')['data']['items'];
            // Blogs starts with the existing published guides; no fabricated articles or dates.
            if (!Page::where('slug', 'blogs')->exists()) {
                $this->savePage('blogs', 'Blogs', ['blocks' => [
                    $block('banner', ['title' => 'A little knowledge. A clearer next step.', 'subtitle' => 'Explore study abroad guides, application resources, and answers to your questions.', 'eyebrow' => 'BLOGS & RESOURCES']),
                    $block('cards', ['heading' => 'Study abroad guides & resources', 'description' => 'Start with practical information for your next chapter.', 'items' => $resources]),
                    $block('cards', ['heading' => 'Prepare your application documents', 'description' => 'Understand the MOI, LOR, and SOP.', 'items' => array_slice($links, 1)]),
                ]], 'Explore study abroad guides and application document resources with Vihaan Overseas.');
            }
            $this->savePage('knowledge-center', 'Knowledge Center', ['blocks' => [
                $block('banner', ['title' => 'A little knowledge. A confident next step.', 'subtitle' => 'Explore guides and prepare your study abroad documents.', 'eyebrow' => 'KNOWLEDGE CENTER']),
                $block('cards', ['heading' => 'Resources for your next chapter', 'description' => 'Find practical guidance for your study abroad application.', 'items' => $links]),
            ]], 'Explore blogs, MOI, LOR, and SOP guidance with Vihaan Overseas.');

            $menu = NavigationMenu::where('location', 'header_main')->first();
            if ($menu) {
                $parent = NavigationMenuItem::firstOrCreate(['menu_id' => $menu->id, 'parent_id' => null, 'url' => '/knowledge-center'], ['title' => 'Knowledge Center', 'sort_order' => 6, 'is_active' => true, 'target' => '_self']);
                NavigationMenuItem::where('parent_id', $parent->id)->update(['is_active' => false]);
                foreach ($links as $order => $link) NavigationMenuItem::updateOrCreate(
                    ['menu_id' => $menu->id, 'parent_id' => $parent->id, 'url' => $link['url']],
                    ['title' => $link['title'], 'sort_order' => $order + 1, 'target' => '_self', 'is_active' => true],
                );
            }
            SiteSetting::create(['key' => 'knowledge_center_documents_v1', 'value' => '1', 'group' => 'system', 'type' => 'text']);
        });
        SiteSetting::clearCache();
    }

    private function savePage(string $slug, string $title, array $content, string $description): void
    {
        $page = Page::firstOrCreate(['slug' => $slug], ['title' => $title, 'template' => 'managed', 'status' => 'published', 'published_at' => now()]);
        if (!$page->wasRecentlyCreated) {
            $page->load(['seo', 'sections']);
            PageRevision::create(['page_id' => $page->id, 'user_id' => null, 'title' => 'Before Knowledge Center update', 'snapshot' => ['page' => $page->toArray(), 'seo' => $page->seo?->toArray(), 'sections' => $page->sections->toArray()], 'created_at' => now()]);
        }
        $page->update(['template' => 'managed', 'content_json' => array_replace($page->content_json ?? [], $content)]);
        $page->seo()->updateOrCreate([], ['seo_title' => $title.' | Vihaan Overseas', 'meta_description' => $description, 'robots_index' => true, 'robots_follow' => true, 'sitemap_include' => true]);
    }
}
