<?php

use App\Models\{Page, SiteSetting};
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Add the managed Thank You conversion page and SEO tracking script settings
     * on existing databases without overwriting any saved content or settings.
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $definition = require database_path('content/website.php');
        $thankYou = $definition['pages']['thank-you'] ?? null;

        DB::transaction(function () use ($thankYou) {
            if ($thankYou) {
                $page = Page::firstOrCreate(
                    ['slug' => 'thank-you'],
                    [
                        'title' => $thankYou['title'],
                        'template' => 'managed',
                        'status' => 'published',
                        'published_at' => now(),
                        'content_json' => $thankYou['content'],
                    ]
                );

                $seoDefaults = $thankYou['seo'] ?? [];
                $page->seo()->firstOrCreate([], [
                    'seo_title' => $seoDefaults['seo_title'] ?? 'Thank You | Vihaan Overseas',
                    'meta_description' => $seoDefaults['meta_description'] ?? 'Thank you for submitting your study abroad consultation request with Vihaan Overseas.',
                    'robots_index' => $seoDefaults['robots_index'] ?? false,
                    'robots_follow' => $seoDefaults['robots_follow'] ?? true,
                    'sitemap_include' => $seoDefaults['sitemap_include'] ?? false,
                ]);
            }

            foreach (['head_scripts', 'body_scripts', 'thank_you_scripts'] as $key) {
                SiteSetting::firstOrCreate(
                    ['key' => $key],
                    ['group' => 'scripts', 'value' => '', 'type' => 'textarea']
                );
            }
        });

        SiteSetting::clearCache();
    }

    public function down(): void
    {
        // Intentionally left blank to preserve live CMS pages and tracking settings on rollback.
    }
};
