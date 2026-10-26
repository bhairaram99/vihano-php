<?php

namespace Tests\Feature;

use App\Models\{Page, SiteSetting, User};
use Database\Seeders\ServicePagesSeeder;
use Tests\TestCase;

class ServicePagesTest extends TestCase
{
    public function test_supplied_service_pages_render_their_own_content_and_actions(): void
    {
        $definitions = require database_path('content/services.php');
        foreach ($definitions as $slug => $d) {
            $response = $this->get('/services/'.$slug)->assertOk()
                ->assertSee($d['intro_heading'])->assertSee($d['description'])
                ->assertSee($d['hero_image'])->assertSee($d['cta_heading'])->assertSee($d['cta_button'])
                ->assertSee('/contact-us#consultation-form')->assertSee('assets/data/Experience.png')
                ->assertSee('The Ones Who Truly Believed in Us!');
            foreach ($d['paragraphs'] as $paragraph) $response->assertSee($paragraph);
            foreach ($d['options'] as $option) $response->assertSee($option['title']);
            $this->assertFileExists(public_path($d['hero_image']));
            $page = Page::where('slug', 'services/'.$slug)->firstOrFail();
            $this->assertSame(1, $page->revisions()->where('title', 'Before service page redesign')->count());
        }
    }

    public function test_remaining_service_upgrade_preserves_earlier_edits_and_saves_a_revision(): void
    {
        $earlier = Page::where('slug', 'services/career-counseling')->firstOrFail();
        $content = $earlier->content_json;
        $content['blocks'][0]['data']['heading'] = 'Keep my saved counselling headline';
        $earlier->update(['content_json' => $content]);
        $earlierRevisions = $earlier->revisions()->count();
        $later = Page::where('slug', 'services/health-insurance')->firstOrFail();
        $oldContent = $later->content_json;
        $oldContent['blocks'][0]['data']['heading'] = 'Previous insurance headline';
        $later->update(['content_json' => $oldContent]);
        SiteSetting::where('key', 'service_pages_content_v2')->delete();

        $this->seed(ServicePagesSeeder::class);

        $this->assertSame($content, $earlier->fresh()->content_json);
        $this->assertSame($earlierRevisions, $earlier->revisions()->count());
        $this->assertSame($oldContent, $later->revisions()->orderByDesc('id')->firstOrFail()->snapshot['page']['content_json']);
        $this->get('/services/health-insurance')->assertOk()->assertSee('Global Healthcare Coverage')->assertDontSee('Previous insurance headline');
        $revisionCount = $later->revisions()->count();
        $this->seed(ServicePagesSeeder::class);
        $this->assertSame($revisionCount, $later->revisions()->count());
    }

    public function test_admin_can_edit_service_copy_and_icons_without_reseed_overwriting_it(): void
    {
        $page = Page::where('slug', 'services/education-loan')->firstOrFail();
        $content = $page->content_json;
        $content['blocks'][0]['data']['heading'] = 'Your education funding starts here';
        $content['blocks'][1]['data']['paragraphs'][0] = 'Saved financial aid guidance.';
        $content['blocks'][3]['data']['items'][0]['title'] = 'Updated funding guidance';
        $content['blocks'][3]['data']['items'][0]['image'] = 'assets/medical/icon/Study-Materials.png';
        $this->actingAs(User::where('role', 'editor')->firstOrFail())
            ->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $content])
            ->assertSessionHasNoErrors();
        $savedContent = $page->fresh()->content_json;
        $this->seed(ServicePagesSeeder::class);
        $this->assertSame($savedContent, $page->fresh()->content_json);
        $this->get($page->getUrl())->assertOk()->assertSee('Your education funding starts here')
            ->assertSee('Saved financial aid guidance.')->assertSee('Updated funding guidance')
            ->assertSee('assets/medical/icon/Study-Materials.png');
    }

    public function test_invalid_service_links_and_missing_card_titles_are_rejected(): void
    {
        $page = Page::where('slug', 'services/career-counseling')->firstOrFail();
        $this->actingAs(User::where('role', 'editor')->firstOrFail());
        $content = $page->content_json;
        $content['blocks'][0]['data']['button_url'] = 'javascript:alert(1)';
        $this->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $content])->assertSessionHasErrors('content');
        $content = $page->content_json;
        unset($content['blocks'][3]['data']['items'][0]['title']);
        $this->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $content])->assertSessionHasErrors('content');
    }
}
