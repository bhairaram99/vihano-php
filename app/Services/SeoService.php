<?php

namespace App\Services;

use App\Models\Page;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Request;

class SeoService
{
    public static function getMeta(?Page $page = null): array
    {
        $siteName = SiteSetting::get('site_name', 'Vihaan Overseas Pvt. Ltd.');
        $defaultTitle = SiteSetting::get('default_meta_title', 'Vihaan Overseas | Best Study Abroad Consultant & IELTS/PTE Coaching in Gandhinagar');
        $defaultDesc = SiteSetting::get('default_meta_description', 'Vihaan Overseas is the leading study-abroad consultant in Gandhinagar offering comprehensive overseas education consulting and IELTS/PTE coaching.');
        $defaultOgImage = SiteSetting::get('default_og_image', 'assets/home/Slider-BG.jpg');

        $seo = $page?->seo;

        $title = $seo?->seo_title ?: ($page ? "{$page->title} | {$siteName}" : $defaultTitle);
        $description = $seo?->meta_description ?: $defaultDesc;

        // Canonical URL
        $canonical = $seo?->canonical_url;
        if (empty($canonical)) {
            $canonical = $page ? $page->getUrl() : Request::url();
        }

        // Robots directive: strictly respect non-production environments
        $isProduction = App::environment('production');
        if (!$isProduction) {
            $robots = 'noindex, nofollow';
        } else {
            $robots = $seo ? $seo->getRobotsDirective() : 'index, follow';
        }

        // Open Graph
        $ogTitle = $seo?->og_title ?: $title;
        $ogDescription = $seo?->og_description ?: $description;
        $ogImage = $seo?->og_image ?: $defaultOgImage;
        if ($ogImage && !str_starts_with($ogImage, 'http://') && !str_starts_with($ogImage, 'https://')) {
            $ogImage = asset($ogImage);
        }

        $ogType = $seo?->og_type ?: 'website';
        $twitterCard = $seo?->twitter_card ?: 'summary_large_image';

        // JSON-LD Schema
        $schema = $seo?->json_ld_schema;
        if (empty($schema)) {
            $schema = self::buildDefaultSchema($page, $title, $description, $canonical);
        }

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => $robots,
            'og_title' => $ogTitle,
            'og_description' => $ogDescription,
            'og_image' => $ogImage,
            'og_type' => $ogType,
            'og_url' => $canonical,
            'og_site_name' => $siteName,
            'twitter_card' => $twitterCard,
            'google_verification' => SiteSetting::get('google_site_verification'),
            'bing_verification' => SiteSetting::get('bing_site_verification'),
            'schema_json' => !empty($schema) ? json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : null,
        ];
    }

    protected static function buildDefaultSchema(?Page $page, string $title, string $description, string $url): array
    {
        $siteName = SiteSetting::get('site_name', 'Vihaan Overseas Pvt. Ltd.');
        $phone1 = SiteSetting::get('contact_phone_1', '+91 9898487038');
        $phone2 = SiteSetting::get('contact_phone_2', '+91 9898487058');
        $address = SiteSetting::get('contact_address', 'A-314, Pramukh Arcade, Nr. Reliance Cross Road, Kudasan, Gandhinagar - 382421');
        $logo = asset(SiteSetting::get('site_logo', 'assets/Vihaan-Overseas-Logo___Secondary-scaled.png'));

        $organization = [
            '@type' => 'EducationalOrganization',
            'name' => $siteName,
            'url' => url('/'),
            'logo' => $logo,
            'telephone' => [$phone1, $phone2],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $address,
                'addressLocality' => 'Gandhinagar',
                'postalCode' => '382421',
                'addressRegion' => 'Gujarat',
                'addressCountry' => 'IN',
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.9',
                'reviewCount' => '741',
            ],
        ];

        if (!$page || $page->slug === 'home') {
            return [
                '@context' => 'https://schema.org',
                '@graph' => [
                    $organization,
                    [
                        '@type' => 'WebSite',
                        'name' => $siteName,
                        'url' => url('/'),
                        'description' => $description,
                    ],
                ],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $organization,
                [
                    '@type' => 'WebPage',
                    'name' => $title,
                    'url' => $url,
                    'description' => $description,
                    'isPartOf' => [
                        '@type' => 'WebSite',
                        'name' => $siteName,
                        'url' => url('/'),
                    ],
                    'breadcrumb' => [
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => [
                            [
                                '@type' => 'ListItem',
                                'position' => 1,
                                'name' => 'Home',
                                'item' => url('/'),
                            ],
                            [
                                '@type' => 'ListItem',
                                'position' => 2,
                                'name' => $page->title,
                                'item' => $url,
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function generateSitemapXml(): string
    {
        $pages = Page::with('seo')
            ->published()
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($pages as $page) {
            $seo = $page->seo;
            // Exclude if explicitly not included or robots_index is false
            if ($seo && (!$seo->sitemap_include || !$seo->robots_index)) {
                continue;
            }

            $loc = htmlspecialchars($page->getUrl(), ENT_XML1);
            $lastmod = ($page->updated_at ?? now())->tz('UTC')->toAtomString();
            $changefreq = $seo?->sitemap_changefreq ?: 'weekly';
            $priority = number_format($seo?->sitemap_priority ?? ($page->slug === 'home' ? 1.0 : 0.8), 1);

            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "    <changefreq>{$changefreq}</changefreq>\n";
            $xml .= "    <priority>{$priority}</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return $xml;
    }

    public static function generateRobotsTxt(): string
    {
        if (!App::environment('production')) {
            return "User-agent: *\nDisallow: /\n# Environment is not production. Indexing is disabled.";
        }

        $custom = SiteSetting::get('robots_txt_content');
        if (!empty($custom)) {
            return $custom;
        }

        return "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /api/\n\nSitemap: " . url('/sitemap.xml');
    }

    public static function runDiagnostics(): array
    {
        $pages = Page::with('seo')->get();
        $issues = [];
        $titlesSeen = [];

        foreach ($pages as $page) {
            $seo = $page->seo;
            $title = $seo?->seo_title ?: $page->title;

            // Missing title
            if (empty($title)) {
                $issues[] = [
                    'severity' => 'danger',
                    'page_id' => $page->id,
                    'page_title' => $page->title,
                    'issue' => 'Missing SEO Title',
                    'recommendation' => 'Add an explicit 50-60 character SEO title.',
                ];
            } else {
                if (isset($titlesSeen[$title])) {
                    $issues[] = [
                        'severity' => 'warning',
                        'page_id' => $page->id,
                        'page_title' => $page->title,
                        'issue' => "Duplicate Title (shares title with '{$titlesSeen[$title]}')",
                        'recommendation' => 'Ensure each page has a unique, descriptive title.',
                    ];
                } else {
                    $titlesSeen[$title] = $page->title;
                }

                if (strlen($title) > 70) {
                    $issues[] = [
                        'severity' => 'info',
                        'page_id' => $page->id,
                        'page_title' => $page->title,
                        'issue' => 'Title is long (' . strlen($title) . ' characters)',
                        'recommendation' => 'Keep title under 60-70 characters to avoid truncation in Google SERPs.',
                    ];
                }
            }

            // Missing Meta Description
            if (empty($seo?->meta_description)) {
                $issues[] = [
                    'severity' => 'danger',
                    'page_id' => $page->id,
                    'page_title' => $page->title,
                    'issue' => 'Missing Meta Description',
                    'recommendation' => 'Add a 140-160 character meta description containing key search phrases.',
                ];
            } elseif (strlen($seo->meta_description) < 70) {
                $issues[] = [
                    'severity' => 'warning',
                    'page_id' => $page->id,
                    'page_title' => $page->title,
                    'issue' => 'Meta Description too short (' . strlen($seo->meta_description) . ' characters)',
                    'recommendation' => 'Provide a more informative description of at least 120 characters.',
                ];
            }

            // Noindex Directive
            if ($seo && !$seo->robots_index) {
                $issues[] = [
                    'severity' => 'warning',
                    'page_id' => $page->id,
                    'page_title' => $page->title,
                    'issue' => 'Page marked as NOINDEX',
                    'recommendation' => 'Verify if this page should intentionally be hidden from search engines.',
                ];
            }

            // Sitemap Exclusion
            if ($seo && !$seo->sitemap_include && $page->isPublished()) {
                $issues[] = [
                    'severity' => 'info',
                    'page_id' => $page->id,
                    'page_title' => $page->title,
                    'issue' => 'Published page excluded from XML sitemap',
                    'recommendation' => 'Enable sitemap inclusion if you want search engines to crawl this page.',
                ];
            }

            // Draft Status
            if ($page->status === 'draft') {
                $issues[] = [
                    'severity' => 'info',
                    'page_id' => $page->id,
                    'page_title' => $page->title,
                    'issue' => 'Page is in Draft status',
                    'recommendation' => 'Review content and publish when ready.',
                ];
            }
        }

        return $issues;
    }
}
