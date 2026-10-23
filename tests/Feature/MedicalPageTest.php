<?php

namespace Tests\Feature;

use App\Models\{NavigationMenu, Page, User};
use Database\Seeders\MedicalPageSeeder;
use Tests\TestCase;

class MedicalPageTest extends TestCase
{
    public function test_medical_menu_contains_only_the_mbbs_page(): void
    {
        $menu = NavigationMenu::where('location', 'header_main')->firstOrFail();
        $medical = $menu->allItems()->whereNull('parent_id')->where('url', '/study-mbbs-abroad')->firstOrFail();
        $this->assertSame(['Study MBBS Abroad'], $medical->children->pluck('title')->all());
        $this->assertSame(['/study-mbbs-abroad'], $medical->children->pluck('url')->all());
        $this->get('/')->assertOk()->assertSee('Study MBBS Abroad')->assertDontSee('Explore Medical');
    }

    public function test_medical_page_renders_supplied_content_and_assets(): void
    {
        $response = $this->get('/study-mbbs-abroad')->assertOk();
        foreach (['Study MBBS Abroad', 'Learn the Medical Magic Abroad!', 'Why Choose Poland for MBBS?', 'Why Choose Georgia for MBBS?', 'Why Choose Kazakhstan for MBBS?', 'Why Choose Vietnam for MBBS?', 'Documentation Support', 'Enter the World of Medicine with us!', 'assets/medical/Study-MBBS-in-Europe-2.png', 'assets/medical/icon/Study-Materials.png', 'assets/medical/icon/Experience.png'] as $text) $response->assertSee($text);
        $response->assertSee('name="source_page" value="study-mbbs-abroad"', false)
            ->assertSee('value="MBBS Abroad" selected', false)->assertDontSee('Try a free demo');
    }

    public function test_medical_content_is_editable_and_reseeding_preserves_edits(): void
    {
        $page = Page::where('slug', 'study-mbbs-abroad')->firstOrFail();
        $content = $page->content_json;
        foreach ($content['blocks'] as &$block) {
            if ($block['type'] === 'medical_destinations') $block['data']['items'][0]['benefits'][0] = 'Updated Poland benefit';
        }
        unset($block);
        $this->actingAs(User::where('role', 'editor')->firstOrFail())
            ->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $content])
            ->assertSessionHasNoErrors();
        $this->seed(MedicalPageSeeder::class);
        $this->assertSame($content, $page->fresh()->content_json);
        $this->get($page->getUrl())->assertOk()->assertSee('Updated Poland benefit');
    }
}
