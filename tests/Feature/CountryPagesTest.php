<?php

namespace Tests\Feature;

use App\Models\{MediaFile, Page, SiteSetting, User};
use Database\Seeders\{CountryFlagPathsSeeder, CountryPagesSeeder};
use Tests\TestCase;

class CountryPagesTest extends TestCase
{
    public function test_moved_flag_references_are_repaired_in_existing_database_content(): void
    {
        $page = Page::where('slug', 'study-abroad/canada')->firstOrFail();
        $content = $page->content_json;
        $content['flag'] = 'assets/country/Canada.png';
        $content['blocks'][0]['data']['title'] = 'Keep my saved country headline';
        $page->update(['content_json' => $content]);
        $section = $page->sections()->create(['section_type' => 'cards', 'sort_order' => 1, 'is_active' => true, 'data' => ['items' => [['flag' => 'assets/country/poland.png']]]]);
        $page->seo->update(['og_image' => 'assets/country/Canada.png']);
        SiteSetting::set('custom_flag_image', 'assets/country/australia.png');
        $media = MediaFile::create(['original_name' => 'Canada flag', 'file_name' => 'Canada.png', 'file_path' => 'assets/country/Canada.png', 'disk' => 'public', 'mime_type' => 'image/png', 'file_size' => 627]);

        $this->seed(CountryFlagPathsSeeder::class);
        $this->seed(CountryFlagPathsSeeder::class);

        $this->assertSame('assets/country/country-flags/Canada.png', $page->fresh()->content_json['flag']);
        $this->assertSame('Keep my saved country headline', $page->fresh()->content_json['blocks'][0]['data']['title']);
        $this->assertSame('assets/country/country-flags/poland.png', $section->fresh()->data['items'][0]['flag']);
        $this->assertSame('assets/country/country-flags/Canada.png', $page->fresh()->seo->og_image);
        $this->assertSame('assets/country/country-flags/australia.png', SiteSetting::get('custom_flag_image'));
        $this->assertSame('assets/country/country-flags/Canada.png', $media->fresh()->file_path);
        $this->get('/')->assertOk()->assertSee('assets/country/country-flags/Canada.png');
    }

    public function test_destination_guides_render_their_own_content_and_available_assets(): void
    {
        $headings = [
            'usa' => 'USA Education Consultant', 'australia' => 'With One Best Study', 'poland' => 'With an Expert Poland',
            'canada' => 'One Best known Study', 'new-zealand' => 'New Zealand Consultant', 'germany' => 'in Germany Consultant', 'uk' => 'With Best Study in UK',
            'france' => 'France Consultant', 'malta' => 'Malta Study Visa Consultant', 'ireland' => 'Get a First-Rate Education', 'finland' => 'in Finland Consultant',
        ];
        foreach ($headings as $slug => $heading) {
            $response = $this->get('/study-abroad/'.$slug)->assertOk()->assertSee($heading)->assertSee('vo-country-hero');
            if ($slug === 'malta') {
                $response->assertSee('vo-country-university-grid')->assertDontSee('vo-country-logo-list');
            } else {
                $response->assertSee('vo-country-logo-list');
            }
            // Every local asset rendered by the guide must exist, not just return a 200 page.
            preg_match_all('~src="([^"]+)"~', $response->getContent(), $matches);
            foreach (array_unique($matches[1]) as $asset) {
                $path = ltrim(parse_url(html_entity_decode($asset), PHP_URL_PATH) ?? '', '/');
                if (str_starts_with($path, 'assets/')) $this->assertFileExists(public_path($path));
            }
        }
        $this->get('/study-abroad/usa')->assertSee('Massachusetts Institute of Technology (MIT)')
            ->assertSee('Admission Process for Study in USA')->assertSee('Income Tax Returns (ITR)')
            ->assertSee('QS World Ranking 2023')->assertSee('value="USA" selected', false);
        $this->get('/study-abroad/australia')->assertSee('University of Tasmania')->assertSee('QS Ranking 2024')->assertSee('AUD 20,000 - 45,000');
        $this->get('/study-abroad/poland')->assertSee('EUR 2000 to 8000')->assertSee('Poland Study Intakes')->assertDontSee('Admission Process for Study in USA');
        $this->get('/study-abroad/canada')->assertSee('Admission Process for Study in Canada')->assertSee('GIC Payment (Optional)')
            ->assertSee('Minimum Requirements for Study in Canada')->assertSee('TOEFL')->assertSee('Document Checklist to Study in Canada')->assertSee('Visa and Biometrics Fees');
        $this->get('/study-abroad/new-zealand')->assertSee('Auckland University of Technology')->assertSee('NZD 22,000 to 35,000')
            ->assertSee('vo-country-video-single')->assertSee('value="New Zealand" selected', false);
        $this->get('/study-abroad/germany')->assertSee('Technical University of Munich')->assertSee('QS WUR, 2024')->assertSee('Germany Study Intakes')->assertDontSee('vo-country-video-card');
        $this->get('/study-abroad/uk')->assertSee('University of Cambridge')->assertSee('QS Rank 2024')->assertSee('UK Study Intakes')->assertSee('value="UK" selected', false);
        $this->get('/study-abroad/france')->assertSee('EUR 21,400')->assertSee('France Study Intakes')->assertSee('vo-country-video-single');
        $this->get('/study-abroad/malta')->assertSee('Global College Malta (GCM)')->assertSee('EUR 2000 to 10,800')->assertSee('vo-country-video-single');
        $this->get('/study-abroad/ireland')->assertSee('Trinity College Dublin')->assertSee('Tuition Fee per year (EUR)')->assertSee('The Walsh Fellowship')
            ->assertSee('Fulbright Scholarships')->assertSee('vo-country-scholarship-list')->assertDontSee('vo-country-video-card');
        $this->get('/study-abroad/finland')->assertSee('EUR 6000 TO 18,000')->assertSee('Finland Study Intakes')->assertDontSee('vo-country-video-card');
    }

    public function test_editor_can_save_tables_and_add_youtube_links_without_losing_guide_content(): void
    {
        $page = Page::where('slug', 'study-abroad/usa')->firstOrFail();
        $content = $page->content_json;
        $tableIndex = array_search('country_tables', array_column($content['blocks'], 'type'));
        $videoIndex = array_search('country_videos', array_column($content['blocks'], 'type'));
        $content['blocks'][$tableIndex]['data']['tables'][0]['rows'][0][1] = '$60,000 - $80,000';
        $content['blocks'][$videoIndex]['data']['items'][0]['url'] = 'https://youtu.be/abcdefghijk';
        $this->actingAs(User::where('role', 'editor')->firstOrFail())->put(route('admin.pages.content.update', $page), [
            'mode' => 'fields', 'content' => $content,
        ])->assertSessionHasNoErrors()->assertRedirect();
        array_walk_recursive($content, function (&$value) { if ($value === '') $value = null; });
        $this->assertSame($content, $page->fresh()->content_json);
        $this->assertSame(1, $page->revisions()->where('title', 'like', 'Before website content edit%')->count());
        $this->get($page->getUrl())->assertOk()->assertSee('$60,000 - $80,000')
            ->assertSee('https://www.youtube-nocookie.com/embed/abcdefghijk', false)->assertSee('Video coming soon');
    }

    public function test_invalid_video_hosts_and_malformed_table_rows_are_rejected(): void
    {
        $page = Page::where('slug', 'study-abroad/australia')->firstOrFail();
        $this->actingAs(User::where('role', 'editor')->firstOrFail());
        $content = $page->content_json;
        $videoIndex = array_search('country_videos', array_column($content['blocks'], 'type'));
        $content['blocks'][$videoIndex]['data']['items'][0]['url'] = 'https://youtube.com.example.com/watch?v=abcdefghijk';
        $this->put(route('admin.pages.content.update', $page), ['mode' => 'json', 'content_raw' => json_encode($content)])
            ->assertSessionHasErrors('content');
        $content = $page->content_json;
        $tableIndex = array_search('country_tables', array_column($content['blocks'], 'type'));
        $content['blocks'][$tableIndex]['data']['tables'][0]['rows'][0][] = 'Unexpected cell';
        $this->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $content])
            ->assertSessionHasErrors('content');
    }

    public function test_country_guides_and_canada_five_column_requirements_remain_editable(): void
    {
        $this->actingAs(User::where('role', 'editor')->firstOrFail());
        foreach (['canada', 'new-zealand', 'germany', 'uk', 'france', 'malta', 'ireland', 'finland'] as $slug) {
            $page = Page::where('slug', 'study-abroad/'.$slug)->firstOrFail();
            $this->get(route('admin.pages.content.edit', $page))->assertOk();
            $this->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $page->content_json])
                ->assertSessionHasNoErrors()->assertRedirect();
            $this->get($page->getUrl())->assertOk();
        }
        $page = Page::where('slug', 'study-abroad/canada')->firstOrFail();
        $content = $page->content_json;
        $requirements = collect($content['blocks'])->first(fn ($b) => $b['type'] === 'country_tables' && ($b['data']['tables'][0]['heading'] ?? '') === 'Minimum Requirements for Study in Canada');
        $this->assertCount(5, $requirements['data']['tables'][0]['columns']);
        $this->assertSame('80 Overall', $requirements['data']['tables'][0]['rows'][0][4]);
    }

    public function test_second_country_upgrade_preserves_the_first_batch_and_snapshots_existing_pages(): void
    {
        SiteSetting::set('country_pages_design_v1', '1', 'system');
        $usa = Page::where('slug', 'study-abroad/usa')->firstOrFail();
        $usaContent = $usa->content_json;
        $usaContent['blocks'][0]['data']['heading'] = 'Keep my USA edit';
        $usa->update(['content_json' => $usaContent]);
        foreach (['canada', 'new-zealand', 'germany', 'uk'] as $slug) {
            Page::where('slug', 'study-abroad/'.$slug)->update(['content_json' => json_encode(['blocks' => []])]);
        }
        $this->seed(CountryPagesSeeder::class);
        $this->assertSame($usaContent, $usa->fresh()->content_json);
        foreach (['canada', 'new-zealand', 'germany', 'uk'] as $slug) {
            $page = Page::where('slug', 'study-abroad/'.$slug)->firstOrFail();
            $this->assertSame('country_hero', $page->content_json['blocks'][0]['type']);
            $this->assertSame(['blocks' => []], $page->revisions()->latest('id')->first()->snapshot['page']['content_json']);
            $content = $page->content_json;
            $content['blocks'][0]['data']['heading'] = 'Keep my later '.$slug.' edit';
            $page->update(['content_json' => $content]);
        }
        $this->seed(CountryPagesSeeder::class);
        foreach (['canada', 'new-zealand', 'germany', 'uk'] as $slug) {
            $page = Page::where('slug', 'study-abroad/'.$slug)->firstOrFail();
            $this->assertSame('Keep my later '.$slug.' edit', $page->content_json['blocks'][0]['data']['heading']);
        }
    }

    public function test_third_country_upgrade_preserves_earlier_batches_and_snapshots_the_four_new_pages(): void
    {
        SiteSetting::set('country_pages_design_v1', '1', 'system');
        SiteSetting::set('country_pages_design_v2', '1', 'system');
        $canada = Page::where('slug', 'study-abroad/canada')->firstOrFail();
        $canadaContent = $canada->content_json;
        $canadaContent['blocks'][0]['data']['heading'] = 'Keep my Canada headline';
        $canada->update(['content_json' => $canadaContent]);
        $newSlugs = ['france', 'malta', 'ireland', 'finland'];
        foreach ($newSlugs as $slug) {
            Page::where('slug', 'study-abroad/'.$slug)->update(['content_json' => json_encode(['blocks' => []])]);
        }
        $this->seed(CountryPagesSeeder::class);
        $this->assertSame($canadaContent, $canada->fresh()->content_json);
        foreach ($newSlugs as $slug) {
            $page = Page::where('slug', 'study-abroad/'.$slug)->firstOrFail();
            $this->assertSame('country_hero', $page->content_json['blocks'][0]['type']);
            $this->assertSame(['blocks' => []], $page->revisions()->latest('id')->first()->snapshot['page']['content_json']);
            $content = $page->content_json;
            $content['blocks'][0]['data']['heading'] = 'Keep my later '.$slug.' headline';
            $page->update(['content_json' => $content]);
        }
        $this->seed(CountryPagesSeeder::class);
        foreach ($newSlugs as $slug) {
            $page = Page::where('slug', 'study-abroad/'.$slug)->firstOrFail();
            $this->assertSame('Keep my later '.$slug.' headline', $page->content_json['blocks'][0]['data']['heading']);
        }
    }

    public function test_country_upgrade_snapshots_only_the_requested_pages_and_preserves_later_edits(): void
    {
        $page = Page::where('slug', 'study-abroad/usa')->firstOrFail();
        $page->update(['status' => 'draft', 'content_json' => ['blocks' => []]]);
        $page->seo->update(['seo_title' => 'Keep my SEO title']);
        $userPasswords = User::pluck('password', 'id')->all();
        $home = Page::where('slug', 'home')->firstOrFail()->toArray();
        SiteSetting::set('contact_phone_1', '1234567890');
        $this->seed(CountryPagesSeeder::class);
        $this->assertSame(['blocks' => []], $page->revisions()->latest('id')->first()->snapshot['page']['content_json']);
        $this->assertSame('draft', $page->fresh()->status);
        $this->assertSame('Keep my SEO title', $page->fresh()->seo->seo_title);
        $content = $page->fresh()->content_json;
        $content['blocks'][0]['data']['heading'] = 'Keep my later edit';
        $page->update(['content_json' => $content]);
        $this->seed(CountryPagesSeeder::class);
        $this->assertSame($content, $page->fresh()->content_json);
        $this->assertSame($userPasswords, User::pluck('password', 'id')->all());
        $this->assertSame($home, Page::where('slug', 'home')->firstOrFail()->toArray());
        $this->assertSame('1234567890', SiteSetting::get('contact_phone_1'));
    }
}
