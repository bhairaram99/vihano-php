<?php

use App\Models\SiteSetting;
use Database\Seeders\HeroPathwaysSeeder;
use Database\Seeders\HomepageVisualsRefreshSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;

return new class extends Migration
{
    /**
     * Apply the refreshed hero pathway, intro, coaching, and transparent footer logo
     * assets to existing databases (such as production servers skipping full re-seeding).
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        Artisan::call('db:seed', [
            '--class' => HeroPathwaysSeeder::class,
            '--force' => true,
        ]);

        Artisan::call('db:seed', [
            '--class' => HomepageVisualsRefreshSeeder::class,
            '--force' => true,
        ]);

        SiteSetting::clearCache();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left blank to preserve live CMS content on rollback.
    }
};
