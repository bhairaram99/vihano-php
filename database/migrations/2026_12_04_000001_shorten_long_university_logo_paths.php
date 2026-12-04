<?php

use App\Models\{MediaFile, Page, PageSection, SeoMeta, SiteSetting};
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Rewrite shortened university logo asset paths in existing databases
     * so Windows/Plesk-compatible filenames stay linked without losing edits.
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $replacements = [
            'assets/country/New_Zealand-university/ACADEMIC-COLLEGES-GROUP-ACG-SENIOR-COLLEGE-PARNELL-COLLEGE-SUNDERLAND-STRATHALLAN-TAURANGA-NEW-ZEALAND-INTERNATIONAL-COLLEGE-NORTON-COLLEGE-THE-CAMPBELL-INSTITUTE.png' => 'assets/country/New_Zealand-university/ACG-COLLEGES.png',
            'assets/country/New_Zealand-university/AUCKLAND-INSTITUTE-OF-STUDIES-Formerly-AIS-ST.HELENS.png' => 'assets/country/New_Zealand-university/AUCKLAND-INSTITUTE-OF-STUDIES.png',
            'assets/country/New_Zealand-university/NORTH-SHORE-INTERNATIONAL-ACADEMY-NSIA-ACG-GROUP.png' => 'assets/country/New_Zealand-university/NSIA-ACG-GROUP.png',
            'assets/country/France/Aivancity-Paris-Cachan-La-Grande-Ecole-de-lintelligence-Artificielle-Et-De-La-Data.png' => 'assets/country/France/Aivancity-Paris-Cachan.png',
            'assets/country/France/EPITA-School-of-Engineering-And-computer-science.png' => 'assets/country/France/EPITA-School-of-Engineering.png',
            'assets/country/Germany-university/FOM-University-of-Applied-Science-for-Economics-and-Management-1.png' => 'assets/country/Germany-university/FOM-University.png',
            'assets/country/Germany-university/IU-International-University-of-applied-science.png' => 'assets/country/Germany-university/IU-International-University.png',
            'assets/country/usa-university/University-of-Alabama-at-Birmingham-DirectAcceleratedPathway.png' => 'assets/country/usa-university/UAB-University.png',
        ];

        DB::transaction(function () use ($replacements) {
            if (SiteSetting::where('key', 'shortened_university_logo_paths_v1')->exists()) {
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
                'key' => 'shortened_university_logo_paths_v1',
                'value' => '1',
                'group' => 'system',
                'type' => 'text',
            ]);
        });

        SiteSetting::clearCache();
    }

    public function down(): void
    {
        // Intentionally left blank to avoid restoring broken legacy asset paths.
    }
};
