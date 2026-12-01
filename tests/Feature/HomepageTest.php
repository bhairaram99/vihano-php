<?php

namespace Tests\Feature;

use App\Models\{Page, PageRevision, SiteSetting, User};
use Database\Seeders\{HomepageCopySeeder, HomepageRefinementsSeeder};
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
        $response = $this->get('/')->assertOk()
            ->assertSee('assets/home/hero/pathway-study-abroad.png')
            ->assertSee('assets/home/hero/pathway-coaching.png')
            ->assertSee('assets/home/hero/pathway-knowledge-centre.png')
            ->assertSee('assets/home/hero/pathway-career-guidance.png')
            ->assertSee('assets/home/Student-Visa-Consultant-2.png')
            ->assertSee('assets/home/hero/coaching-section.png')
            ->assertSee('assets/vihaan-logo-footer.png')
            ->assertSee('href="tel:+919898487038"', false)
            ->assertSee('vo-call-fab')
            ->assertSee('vo-header-hidden')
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

    public function test_writing_team_copy_updates_saved_homepage_once_and_keeps_layout_assets(): void
    {
        $page = Page::where('slug', 'home')->firstOrFail();
        $content = $page->content_json;
        $content['blocks'][0]['data']['heading'] = 'Previous homepage copy';
        $content['blocks'][0]['data']['image'] = 'assets/home/Slider-BG.jpg';
        $page->update(['content_json' => $content]);
        $otherPage = Page::where('slug', 'about-us')->firstOrFail()->content_json;
        SiteSetting::where('key', 'homepage_writing_copy_v1')->delete();

        $this->seed(HomepageCopySeeder::class);
        $updated = $page->fresh()->content_json;
        $this->assertSame(array_column($content['blocks'], 'type'), array_column($updated['blocks'], 'type'));
        $this->assertSame('assets/home/Slider-BG.jpg', $updated['blocks'][0]['data']['image']);
        $this->assertSame($otherPage, Page::where('slug', 'about-us')->firstOrFail()->content_json);
        $revision = PageRevision::where('page_id', $page->id)->latest('id')->firstOrFail();
        $this->assertSame($content, $revision->snapshot['page']['content_json']);

        $response = $this->get('/')->assertOk()
            ->assertSee('Leading Study-abroad Consultant in Gandhinagar')
            ->assertSee('Renowned Study Abroad Consultant in Gandhinagar')
            ->assertSee('ICEF Accredited')
            ->assertSee('You Can Fly To…')
            ->assertSee('IDP & British Council Certified Mentors')
            ->assertSee('When should I start planning my study abroad procedure?')
            ->assertDontSee('A big future. A personal approach.')
            ->assertDontSee('Your dream score. Our shared goal.');
        $dom = new \DOMDocument;
        @$dom->loadHTML($response->getContent());
        $xpath = new \DOMXPath($dom);
        $this->assertCount(0, $xpath->query('//footer//a[@href="'.route('admin.login').'" or @href="#main-content"]'));

        // An editor can change the imported copy; subsequent deployments keep their edits.
        $updated['blocks'][0]['data']['heading'] = 'An editor updated this headline';
        foreach ($updated['blocks'] as &$block) {
            if ($block['type'] === 'consultation') unset($block['data']['contact_steps']);
        }
        unset($block);
        $this->actingAs(User::where('role', 'editor')->firstOrFail())
            ->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $updated])
            ->assertSessionHasNoErrors();
        $saved = $page->fresh()->content_json;
        $revisionCount = PageRevision::where('page_id', $page->id)->count();
        $this->seed(HomepageCopySeeder::class);
        $this->assertSame($saved, $page->fresh()->content_json);
        $this->assertSame($revisionCount, PageRevision::where('page_id', $page->id)->count());
        $this->get('/')->assertOk()->assertSee('An editor updated this headline')
            ->assertDontSee('vc-contact-steps')->assertDontSee('YOUR NEXT CHAPTER STARTS HERE');
    }
}
