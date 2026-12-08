<?php

namespace Database\Seeders;

use App\Models\{MediaFile, Page, PageRevision, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HeroPathwaysSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (SiteSetting::where('key', 'hero_pathways_v1')->exists()) {
                return;
            }

            $pathwayImages = [
                '/study-abroad' => 'assets/home/hero/pathway-study-abroad.webp',
                '/coaching' => 'assets/home/hero/pathway-coaching.webp',
                '/knowledge-center' => 'assets/home/hero/pathway-knowledge-centre.webp',
                '/services/career-counseling' => 'assets/home/hero/pathway-career-guidance.webp',
            ];

            $page = Page::where('slug', 'home')->first();
            if ($page && isset($page->content_json['blocks'])) {
                $content = $page->content_json;
                foreach ($content['blocks'] as &$block) {
                    if ($block['type'] === 'pathways' && !empty($block['data']['items'])) {
                        foreach ($block['data']['items'] as &$item) {
                            $url = '/' . trim((string) ($item['url'] ?? ''), '/');
                            if (isset($pathwayImages[$url])) {
                                $item['image'] = $pathwayImages[$url];
                            }
                        }
                        unset($item);
                    }
                }
                unset($block);

                if ($content !== $page->content_json) {
                    $page->load(['seo', 'sections']);
                    PageRevision::create([
                        'page_id' => $page->id,
                        'user_id' => null,
                        'title' => 'Before hero pathway images refresh',
                        'snapshot' => [
                            'page' => $page->toArray(),
                            'seo' => $page->seo?->toArray(),
                            'sections' => $page->sections->toArray(),
                        ],
                        'created_at' => now(),
                    ]);
                    $page->update(['content_json' => $content]);
                }
            }

            $mediaAssets = [
                ['name' => 'Hero Office Takeoff Wall (Perfected)', 'path' => 'assets/home/hero/hero1-perfected.webp', 'alt' => 'Vihaan Overseas Pvt. Ltd. Ready For Takeoff'],
                ['name' => 'Hero Career Counselling Session (Perfected)', 'path' => 'assets/home/hero/hero2-perfected.webp', 'alt' => 'Vihaan Overseas career counseling session'],
                ['name' => 'Pathway Card - Study Abroad', 'path' => 'assets/home/hero/pathway-study-abroad.webp', 'alt' => 'Study abroad'],
                ['name' => 'Pathway Card - Vihaan Coaching', 'path' => 'assets/home/hero/pathway-coaching.webp', 'alt' => 'Vihaan coaching'],
                ['name' => 'Pathway Card - Knowledge Centre', 'path' => 'assets/home/hero/pathway-knowledge-centre.webp', 'alt' => 'Knowledge Center'],
                ['name' => 'Pathway Card - Career Guidance', 'path' => 'assets/home/hero/pathway-career-guidance.webp', 'alt' => 'Career guidance'],
            ];

            foreach ($mediaAssets as $asset) {
                $fullPath = public_path($asset['path']);
                $size = file_exists($fullPath) ? filesize($fullPath) : 0;
                $info = file_exists($fullPath) ? @getimagesize($fullPath) : false;

                MediaFile::firstOrCreate(
                    ['file_path' => $asset['path']],
                    [
                        'original_name' => basename($asset['path']),
                        'file_name' => basename($asset['path']),
                        'disk' => 'public',
                        'mime_type' => 'image/png',
                        'file_size' => $size,
                        'width' => $info[0] ?? 1200,
                        'height' => $info[1] ?? 960,
                        'alt_text' => $asset['alt'],
                        'caption' => $asset['name'],
                    ]
                );
            }

            SiteSetting::create([
                'key' => 'hero_pathways_v1',
                'value' => '1',
                'group' => 'system',
                'type' => 'text',
            ]);
        });

        SiteSetting::clearCache();
    }
}
