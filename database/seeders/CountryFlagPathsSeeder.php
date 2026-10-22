<?php

namespace Database\Seeders;

use App\Models\{MediaFile, Page, PageSection, SeoMeta, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, File};

class CountryFlagPathsSeeder extends Seeder
{
    public function run(): void
    {
        $paths = [];
        foreach (File::files(public_path('assets/country/country-flags')) as $file) {
            $paths['assets/country/'.$file->getFilename()] = 'assets/country/country-flags/'.$file->getFilename();
        }

        DB::transaction(function () use ($paths) {
            // Change only moved asset references; retain all saved page text and edits.
            foreach ([Page::class => 'content_json', PageSection::class => 'data'] as $model => $column) {
                $model::chunkById(100, function ($records) use ($column, $paths) {
                    foreach ($records as $record) {
                        $content = $record->{$column};
                        if (!is_array($content)) continue;
                        array_walk_recursive($content, function (&$value) use ($paths) {
                            if (is_string($value)) $value = strtr($value, $paths);
                        });
                        if ($content !== $record->{$column}) $record->update([$column => $content]);
                    }
                });
            }
            foreach ([MediaFile::class => 'file_path', SeoMeta::class => 'og_image', SiteSetting::class => 'value'] as $model => $column) {
                $model::chunkById(100, function ($records) use ($column, $paths) {
                    foreach ($records as $record) {
                        $value = $record->{$column};
                        if (!is_string($value)) continue;
                        $updated = strtr($value, $paths);
                        if ($updated !== $value) $record->update([$column => $updated]);
                    }
                });
            }
        });
        SiteSetting::clearCache();
    }
}
