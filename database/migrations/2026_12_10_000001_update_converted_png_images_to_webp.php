<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $images = [
        'Study-in-Finland',
        '0010J00002C7xhOQAR_badge (1)',
        'coaching-section',
        'hero1-perfected',
        'hero2-perfected',
        'pathway-career-guidance',
        'pathway-coaching',
        'pathway-knowledge-centre',
        'pathway-study-abroad',
        'student-consultant-intro',
        'Study-MBBS-in-Europe-2',
        'Study-MBBS-in-Georgia',
        'Study-MBBS-in-Poland',
    ];

    public function up(): void
    {
        foreach ($this->images as $name) {
            $png = $name . '.png';
            $webp = $name . '.webp';

            $rows = DB::table('media_files')
                ->where('file_name', $png)
                ->orWhere('file_path', 'like', '%' . $png)
                ->get();

            foreach ($rows as $row) {
                $newPath = str_replace($png, $webp, $row->file_path);
                $fullPath = public_path(ltrim($newPath, '/'));
                $newSize = file_exists($fullPath) ? filesize($fullPath) : $row->file_size;

                DB::table('media_files')->where('id', $row->id)->update([
                    'original_name' => str_replace($png, $webp, $row->original_name),
                    'file_name' => str_replace($png, $webp, $row->file_name),
                    'file_path' => $newPath,
                    'mime_type' => 'image/webp',
                    'file_size' => $newSize,
                ]);
            }
        }

        foreach (DB::table('page_sections')->get() as $section) {
            foreach (['settings', 'data', 'content'] as $col) {
                if (!property_exists($section, $col) || empty($section->$col)) {
                    continue;
                }
                $orig = $section->$col;
                $updated = $orig;
                foreach ($this->images as $name) {
                    $updated = str_replace($name . '.png', $name . '.webp', $updated);
                }
                if ($updated !== $orig) {
                    DB::table('page_sections')->where('id', $section->id)->update([$col => $updated]);
                }
            }
        }

        foreach (DB::table('site_settings')->get() as $setting) {
            if (empty($setting->value)) {
                continue;
            }
            $orig = $setting->value;
            $updated = $orig;
            foreach ($this->images as $name) {
                $updated = str_replace($name . '.png', $name . '.webp', $updated);
            }
            if ($updated !== $orig) {
                DB::table('site_settings')->where('id', $setting->id)->update(['value' => $updated]);
            }
        }
    }

    public function down(): void
    {
        // One-way data migration for removed .png files
    }
};
