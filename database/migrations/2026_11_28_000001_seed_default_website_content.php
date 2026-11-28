<?php

use App\Models\Page;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;

return new class extends Migration
{
    /**
     * Seed the default website pages, settings, navigation menus, media entries,
     * and administrator accounts on fresh installations when running migrations.
     */
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        if (Page::where('slug', 'home')->exists() || User::exists()) {
            return;
        }

        Artisan::call('db:seed', [
            '--class' => DatabaseSeeder::class,
            '--force' => true,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left blank to avoid removing CMS content on rollback.
    }
};
