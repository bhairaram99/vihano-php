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
        $headings = ['usa' => 'USA Education Consultant', 'australia' => 'With One Best Study', 'poland' => 'With an Expert Poland'];
        foreach ($headings as $slug => $heading) {
            $response = $this->get('/study-abroad/'.$slug)->assertOk()->assertSee($heading)
                ->assertSee('vo-country-hero')->assertSee('vo-country-logo-list');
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
