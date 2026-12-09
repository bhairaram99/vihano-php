<?php

use App\Models\{MediaFile, Page, PageSection, SeoMeta, SiteSetting};
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Update existing database asset references from replaced PNG files to their WebP versions
     * without overwriting any saved page text, settings, or user accounts.
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $replacements = [
            'assets/country/Study-in-Finland.png' => 'assets/country/Study-in-Finland.webp',
            'assets/home/0010J00002C7xhOQAR_badge (1).png' => 'assets/home/0010J00002C7xhOQAR_badge (1).webp',
            'assets/home/hero/coaching-section.png' => 'assets/home/hero/coaching-section.webp',
            'assets/home/hero/hero1-perfected.png' => 'assets/home/hero/hero1-perfected.webp',
            'assets/home/hero/hero2-perfected.png' => 'assets/home/hero/hero2-perfected.webp',
            'assets/home/hero/pathway-career-guidance.png' => 'assets/home/hero/pathway-career-guidance.webp',
            'assets/home/hero/pathway-coaching.png' => 'assets/home/hero/pathway-coaching.webp',
            'assets/home/hero/pathway-knowledge-centre.png' => 'assets/home/hero/pathway-knowledge-centre.webp',
            'assets/home/hero/pathway-study-abroad.png' => 'assets/home/hero/pathway-study-abroad.webp',
            'assets/home/hero/student-consultant-intro.png' => 'assets/home/hero/student-consultant-intro.webp',
            'assets/medical/Study-MBBS-in-Europe-2.png' => 'assets/medical/Study-MBBS-in-Europe-2.webp',
            'assets/medical/Study-MBBS-in-Georgia.png' => 'assets/medical/Study-MBBS-in-Georgia.webp',
            'assets/medical/Study-MBBS-in-Poland.png' => 'assets/medical/Study-MBBS-in-Poland.webp',
        ];

        DB::transaction(function () use ($replacements) {
            if (SiteSetting::where('key', 'webp_asset_paths_v1')->exists()) {
                return;
            }

            foreach ([Page::class => 'content_json', PageSection::class => 'data'] as $model => $column) {
                $model::chunkById(100, function ($records) use ($column, $replacements) {
                    foreach ($records as $record) {
                        $content = $record->{$column};
                        if (!is_array($content)) {
                            continue;
                        }
                        array_walk_recursive($content, function (&$value) use ($replacements) {
                            if (is_string($value)) {
                                $value = strtr($value, $replacements);
                            }
                        });
                        if ($content !== $record->{$column}) {
                            $record->update([$column => $content]);
                        }
                    }
                });
            }

            foreach ([MediaFile::class => 'file_path', SeoMeta::class => 'og_image', SiteSetting::class => 'value'] as $model => $column) {
                $model::chunkById(100, function ($records) use ($column, $replacements) {
                    foreach ($records as $record) {
                        $value = $record->{$column};
                        if (!is_string($value)) {
                            continue;
                        }
                        $updated = strtr($value, $replacements);
                        if ($updated !== $value) {
                            $record->update([$column => $updated]);
                        }
                    }
                });
            }

            SiteSetting::create([
                'key' => 'webp_asset_paths_v1',
                'value' => '1',
                'group' => 'system',
                'type' => 'text',
            ]);
        });

        SiteSetting::clearCache();
    }

    public function down(): void
    {
        // Intentionally left blank to avoid restoring removed PNG asset paths.
    }
};
