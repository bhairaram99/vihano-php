<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class CoachingVisualsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['ielts', 'pte'] as $exam) {
            $page = Page::where('slug', 'coaching/offline/'.$exam)->first();
            if (!$page) continue;
            $content = $page->content_json;
            foreach ($content['blocks'] ?? [] as $index => $block) {
                if ($block['type'] !== 'coaching_detail') continue;
                foreach (['hero', 'study'] as $image) {
                    $content['blocks'][$index]['data'][$image.'_image'] ??= 'assets/coching/generated/'.$exam.'-'.$image.'.webp';
                    $content['blocks'][$index]['data'][$image.'_image_alt'] ??= $exam === 'ielts'
                        ? 'Students practicing English together with a tutor in a bright library'
                        : 'Students preparing for a computer-based English exam in a modern study space';
                }
            }
            if ($content !== $page->content_json) $page->update(['content_json' => $content]);
        }
    }
}
