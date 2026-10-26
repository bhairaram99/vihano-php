<?php

namespace Database\Seeders;

use App\Models\{Page, PageRevision, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomepageCopySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (SiteSetting::where('key', 'homepage_writing_copy_v1')->exists()) return;
            $page = Page::where('slug', 'home')->first();
            if (!$page || !isset($page->content_json['blocks'])) return;

            $copy = require database_path('content/homepage-copy.php');
            $content = $page->content_json;
            $destinations = array_flip(['USA', 'UK', 'Canada', 'Australia', 'France', 'Poland', 'Malta', 'New Zealand', 'Germany', 'Ireland', 'Finland']);
            $statLabels = ['stat_visa_approvals' => 'Visa Approvals', 'stat_years_experience' => 'Years of Experience', 'stat_students_counseled' => 'Students Success', 'stat_success_rate' => 'Success Rate'];

            foreach ($content['blocks'] as &$block) {
                $type = $block['type'];
                if (isset($copy[$type])) $block['data'] = array_replace($block['data'], $copy[$type]);
                if ($type === 'destinations') {
                    foreach ($block['data']['items'] as &$item) $item['description'] = '';
                    unset($item);
                    usort($block['data']['items'], fn ($a, $b) => ($destinations[str_replace('Study in ', '', $a['title'])] ?? PHP_INT_MAX) <=> ($destinations[str_replace('Study in ', '', $b['title'])] ?? PHP_INT_MAX));
                }
                if ($type === 'stats') {
                    foreach ($block['data']['items'] as &$item) {
                        if (isset($statLabels[$item['setting'] ?? ''])) $item['label'] = $statLabels[$item['setting']];
                    }
                    unset($item);
                }
                if ($type === 'home_services') {
                    foreach ($block['data']['items'] as &$item) {
                        if (($item['url'] ?? '') === '/services/career-counseling') $item['title'] = 'Career Counseling';
                    }
                    unset($item);
                }
            }
            unset($block);

            if ($content !== $page->content_json) {
                $page->load(['seo', 'sections']);
                PageRevision::create([
                    'page_id' => $page->id, 'user_id' => null,
                    'title' => 'Before writing-team homepage copy update',
                    'snapshot' => ['page' => $page->toArray(), 'seo' => $page->seo?->toArray(), 'sections' => $page->sections->toArray()],
                    'created_at' => now(),
                ]);
                $page->update(['content_json' => $content]);
            }
            SiteSetting::create(['key' => 'homepage_writing_copy_v1', 'value' => '1', 'group' => 'system', 'type' => 'text']);
        });
        SiteSetting::clearCache();
    }
}
