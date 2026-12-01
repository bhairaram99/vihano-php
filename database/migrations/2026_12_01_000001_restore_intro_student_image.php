<?php

use App\Models\Page;
use App\Models\PageRevision;
use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        DB::transaction(function () {
            if (SiteSetting::where('key', 'intro_student_image_restored_v1')->exists()) {
                return;
            }

            $page = Page::where('slug', 'home')->first();
            if ($page && isset($page->content_json['blocks'])) {
                $content = $page->content_json;
                foreach ($content['blocks'] as &$block) {
                    if (($block['type'] ?? '') === 'intro') {
                        $block['data']['image'] = 'assets/home/Student-Visa-Consultant-2.png';
                    }
                }
                unset($block);

                if ($content !== $page->content_json) {
                    $page->load(['seo', 'sections']);
                    PageRevision::create([
                        'page_id' => $page->id,
                        'user_id' => null,
                        'title' => 'Before restoring homepage intro student image',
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

            SiteSetting::create([
                'key' => 'intro_student_image_restored_v1',
                'value' => '1',
                'group' => 'system',
                'type' => 'text',
            ]);
        });

        SiteSetting::clearCache();
    }

    public function down(): void
    {
        // Intentionally left blank to preserve live CMS content on rollback.
    }
};
