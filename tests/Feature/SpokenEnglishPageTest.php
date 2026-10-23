<?php

namespace Tests\Feature;

use App\Models\{Page, User};
use Database\Seeders\SpokenEnglishPageSeeder;
use Tests\TestCase;

class SpokenEnglishPageTest extends TestCase
{
    public function test_spoken_english_page_renders_course_content_and_existing_graphic(): void
    {
        $this->get('/coaching/offline/spoken-english')->assertOk()
            ->assertSee('Certified Spoken English Classes in Gandhinagar')
            ->assertSee('Your Journey to Fluent English Starts Here!')
            ->assertSee('Small Batch Sizes')->assertSee('Confidence Boosting')
            ->assertSee('Curriculum Highlights')->assertSee('3 months')
            ->assertSee('assets/coching/Web-graphic-01-2-1536x1177.jpg')
            ->assertSee('Complete Enrollment')->assertSee('What if I miss a class?')
            ->assertSee('vc-contact-grid')->assertSee('vo-coaching-page')
            ->assertSee('name="source_page" value="coaching/offline/spoken-english"', false);
        $this->get('/coaching/spoken-english')->assertRedirect('/coaching/offline/spoken-english');
        $this->get('/')->assertOk()->assertSee('/coaching/offline/spoken-english');
    }

    public function test_course_content_is_editable_and_preserved_by_reseeding(): void
    {
        $page = Page::where('slug', 'coaching/offline/spoken-english')->firstOrFail();
        $content = $page->content_json;
        foreach ($content['blocks'] as &$block) {
            if ($block['type'] === 'spoken_curriculum') $block['data']['duration'] = 'Updated duration';
        }
        unset($block);
        $this->actingAs(User::where('role', 'editor')->firstOrFail())
            ->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $content])
            ->assertSessionHasNoErrors();
        $this->seed(SpokenEnglishPageSeeder::class);
        $this->get($page->getUrl())->assertOk()->assertSee('Updated duration');
        $this->assertSame($content, $page->fresh()->content_json);
    }
}
