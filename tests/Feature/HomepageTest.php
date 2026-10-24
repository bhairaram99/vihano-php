<?php

namespace Tests\Feature;

use App\Models\{Page, SiteSetting, User};
use Database\Seeders\HomepageRefinementsSeeder;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    public function test_homepage_renders_without_a_cms_home_record(): void
    {
        Page::where('slug', 'home')->delete();

        $this->get('/')
            ->assertOk()
            ->assertSee('Our next chapter is on its way.')
            ->assertSee('name="captcha"', false)
            ->assertSee('src="data:image/svg+xml;base64,', false)
            ->assertSee('action="'.route('inquiries.store').'"', false);

        $this->assertDatabaseMissing('pages', ['slug' => 'home']);
    }

    public function test_destination_selection_prefills_the_form_and_preserves_old_input(): void
    {
        $this->get('/?country=Canada')
            ->assertOk()
            ->assertSee('value="Canada" selected', false);

        $this->withSession(['_old_input' => ['preferred_country' => 'UK']])
            ->get('/?country=Canada')
            ->assertOk()
            ->assertSee('value="UK" selected', false)
            ->assertDontSee('value="Canada" selected', false);
    }

    public function test_homepage_has_four_image_only_pathways_and_the_correct_service_assets(): void
    {
        $response = $this->get('/')->assertOk()->assertSee('assets/home/Knowledge-Centre-min.png')
            ->assertSee('vc-contact-grid')->assertSee('vo-country-review-list');
        $dom = new \DOMDocument;
        @$dom->loadHTML($response->getContent());
        $xpath = new \DOMXPath($dom);
        $tiles = $xpath->query('//div[contains(concat(" ", normalize-space(@class), " "), " vo-pathways ")]/a');
        $this->assertCount(4, $tiles);
        foreach ($tiles as $tile) {
            $this->assertCount(1, $tile->getElementsByTagName('img'));
            $this->assertCount(0, $tile->getElementsByTagName('span'));
        }
        foreach (require database_path('content/home-services.php') as $service) {
            $response->assertSee($service['image'])->assertSee($service['url']);
            $this->assertFileExists(public_path($service['image']));
        }
    }

    public function test_homepage_update_preserves_saved_copy_and_admin_edits(): void
    {
        $page = Page::where('slug', 'home')->firstOrFail();
        $content = $page->content_json;
        $content['blocks'][0]['data']['heading'] = 'Preserve my homepage headline';
        foreach ($content['blocks'] as &$block) {
            if ($block['type'] === 'country_reviews') $block['data']['items'][0]['review'] = 'Preserve my saved student feedback.';
        }
        unset($block);
        $page->update(['content_json' => $content]);
        SiteSetting::where('key', 'homepage_refinements_v1')->delete();
        $this->seed(HomepageRefinementsSeeder::class);
        $updated = $page->fresh()->content_json;
        $this->assertSame('Preserve my homepage headline', $updated['blocks'][0]['data']['heading']);
        $this->get('/')->assertOk()->assertSee('Preserve my saved student feedback.');
        foreach ($updated['blocks'] as &$block) {
            if ($block['type'] === 'home_services') $block['data']['items'][0]['title'] = 'My saved counselling label';
        }
        unset($block);
        $this->actingAs(User::where('role', 'editor')->firstOrFail())
            ->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $updated])
            ->assertSessionHasNoErrors();
        $saved = $page->fresh()->content_json;
        $this->seed(HomepageRefinementsSeeder::class);
        $this->assertSame($saved, $page->fresh()->content_json);
        $this->get('/')->assertOk()->assertSee('My saved counselling label');
    }
}
