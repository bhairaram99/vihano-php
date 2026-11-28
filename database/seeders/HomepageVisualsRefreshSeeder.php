<?php

namespace Database\Seeders;

use App\Models\{MediaFile, Page, PageRevision, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomepageVisualsRefreshSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (SiteSetting::where('key', 'homepage_visuals_refresh_v2')->exists()) {
                return;
            }

            $page = Page::where('slug', 'home')->first();
            if ($page && isset($page->content_json['blocks'])) {
                $content = $page->content_json;
                foreach ($content['blocks'] as &$block) {
                    if ($block['type'] === 'intro') {
                        $block['data']['image'] = 'assets/home/hero/student-consultant-intro.png';
                    }
                    if ($block['type'] === 'coaching') {
                        $block['data']['image'] = 'assets/home/hero/coaching-section.png';
                    }
                }
                unset($block);

                if ($content !== $page->content_json) {
                    $page->load(['seo', 'sections']);
                    PageRevision::create([
                        'page_id' => $page->id,
                        'user_id' => null,
                        'title' => 'Before intro, coaching, and footer logo refresh',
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

            SiteSetting::set('site_logo_white', 'assets/vihaan-logo-footer.png', 'general', 'image');

            $mediaAssets = [
                ['name' => 'Student Consultant Intro Circle', 'path' => 'assets/home/hero/student-consultant-intro.png', 'alt' => 'Study abroad consultant in Gandhinagar'],
                ['name' => 'Coaching Studio Classroom', 'path' => 'assets/home/hero/coaching-section.png', 'alt' => 'IELTS and PTE coaching classroom'],
                ['name' => 'Vihaan Overseas Footer Logo (Transparent)', 'path' => 'assets/vihaan-logo-footer.png', 'alt' => 'Vihaan Overseas logo'],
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
                        'width' => $info[0] ?? null,
                        'height' => $info[1] ?? null,
                        'alt_text' => $asset['alt'],
                        'caption' => $asset['name'],
                    ]
                );
            }

            SiteSetting::create([
                'key' => 'homepage_visuals_refresh_v2',
                'value' => '1',
                'group' => 'system',
                'type' => 'text',
            ]);
        });

        SiteSetting::clearCache();
    }
}
