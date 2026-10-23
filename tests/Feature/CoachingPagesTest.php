<?php

namespace Tests\Feature;

use App\Models\{NavigationMenuItem, Page, User};
use App\Services\Website;
use Database\Seeders\CoachingPagesSeeder;
use Tests\TestCase;

class CoachingPagesTest extends TestCase
{
    public function test_offline_pages_render_their_exam_content_and_icons(): void
    {
        $this->get('/coaching/offline/ielts')->assertOk()
            ->assertSee('Master the IELTS Exam')->assertSee('IELTS Listening Test')
            ->assertSee('IELTS Exam Registration')->assertSee('assets/coching/IELTS/Study-Materials.png')
            ->assertSee('name="source_page" value="coaching/offline/ielts"', false);
        $this->get('/coaching/offline/pte')->assertOk()
            ->assertSee('Join the No.1 PTE Class')->assertSee('Globally Recognized Test')
            ->assertSee('Slot Booking for PTE Tests')->assertDontSee('IELTS Listening Test');
        $this->get('/coaching/ielts')->assertRedirect('/coaching/offline/ielts');
        $this->get('/coaching/pte-classes')->assertRedirect('/coaching/offline/pte');
    }

    public function test_online_links_and_old_routes_use_the_external_coaching_site(): void
    {
        foreach (['ielts', 'pte', 'gre', 'sat', 'toefl'] as $course) {
            $this->get('/coaching/online/'.$course)->assertRedirect('https://coaching.vihaaneducation.com/');
            $this->assertSame('https://coaching.vihaaneducation.com/', Website::url('/coaching/online/'.$course));
        }
        $this->get('/coaching/online')->assertRedirect('https://coaching.vihaaneducation.com/');
        $this->assertSame(0, NavigationMenuItem::where('url', 'like', '/coaching/online%')->count());
        $this->get('/')->assertOk()->assertSee('Online Coaching')->assertSee('Offline Coaching');
    }

    public function test_reseeding_preserves_coaching_edits(): void
    {
        $page = Page::where('slug', 'coaching/offline/ielts')->firstOrFail();
        $content = $page->content_json;
        $content['blocks'][0]['data']['title'] = 'My saved IELTS headline';
        $page->update(['content_json' => $content]);
        $this->seed(CoachingPagesSeeder::class);
        $this->assertSame($content, $page->fresh()->content_json);
    }

    public function test_video_boxes_can_be_updated_through_the_admin_panel(): void
    {
        $page = Page::where('slug', 'coaching/offline/pte')->firstOrFail();
        $this->get($page->getUrl())->assertOk()->assertSee('Video coming soon');
        $content = $page->content_json;
        foreach ($content['blocks'] as &$block) {
            if ($block['type'] === 'country_videos') $block['data']['items'][0]['url'] = 'https://youtu.be/abcdefghijk';
        }
        unset($block);
        $this->actingAs(User::where('role', 'editor')->firstOrFail())
            ->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $content])
            ->assertSessionHasNoErrors();
        $this->get($page->getUrl())->assertOk()->assertSee('https://www.youtube-nocookie.com/embed/abcdefghijk', false);
    }
}
