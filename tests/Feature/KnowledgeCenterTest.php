<?php

namespace Tests\Feature;

use App\Models\{NavigationMenu, Page, SiteSetting, User};
use Database\Seeders\KnowledgeCenterSeeder;
use Tests\TestCase;

class KnowledgeCenterTest extends TestCase
{
    public function test_knowledge_menu_has_the_four_requested_options_and_working_pages(): void
    {
        $menu = NavigationMenu::where('location', 'header_main')->firstOrFail();
        $parent = $menu->allItems()->whereNull('parent_id')->where('url', '/knowledge-center')->firstOrFail();
        $this->assertSame(['Blogs', 'MOI – Sample', 'LOR – Sample', 'SOP – Sample'], $parent->children->pluck('title')->all());
        $this->assertSame(['/blogs', '/moi-sample', '/lor-sample', '/sop-sample'], $parent->children->pluck('url')->all());
        foreach ($parent->children as $child) $this->get($child->url)->assertOk();
        $this->get('/')->assertOk()->assertSee('MOI – Sample')->assertSee('/sop-sample')->assertDontSee('Explore Knowledge Center');
        $this->get('/blogs')->assertOk()->assertSee('/knowledge-center/study-abroad-guide');
        $this->get('/knowledge-center')->assertOk()->assertSee('/moi-sample')->assertSee('/lor-sample')->assertSee('/sop-sample');
    }

    public function test_document_pages_have_the_supplied_copy_distinct_images_and_counselling_forms(): void
    {
        $definitions = require database_path('content/knowledge-documents.php');
        $this->assertCount(3, array_unique(array_column($definitions, 'image')));
        $years = SiteSetting::get('stat_years_experience');
        foreach ($definitions as $slug => $data) {
            $response = $this->get('/'.$slug)->assertOk()->assertSee($data['title'])
                ->assertSee($data['image'])->assertSee($data['sample_heading'])->assertSee('11+')
                ->assertSee('Book Your Free Counselling')->assertSee('href="#consultation-form"', false)
                ->assertSee('name="source_page" value="'.$slug.'"', false);
            foreach ($data['paragraphs'] as $paragraph) $response->assertSee($paragraph);
            $this->assertFileExists(public_path($data['image']));
        }
        $this->assertSame($years, SiteSetting::get('stat_years_experience'));
        $this->get('/lor-sample')->assertDontSee('Helps You Obtain Your MOI Certificate');
    }

    public function test_document_copy_samples_images_and_statistics_are_editable_and_survive_reseeding(): void
    {
        $page = Page::where('slug', 'sop-sample')->firstOrFail();
        $content = $page->content_json;
        $content['blocks'][0]['data']['paragraphs'][0] = 'Saved SOP guidance from our team.';
        $content['blocks'][0]['data']['sample_lines'][0] = 'My saved illustrative sample heading';
        $content['blocks'][0]['data']['image'] = 'assets/services/career-counselling.webp';
        $content['blocks'][1]['data']['items'][1]['number'] = '12+';
        $this->actingAs(User::where('role', 'editor')->firstOrFail())
            ->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $content])
            ->assertSessionHasNoErrors();
        $saved = $page->fresh()->content_json;
        $this->seed(KnowledgeCenterSeeder::class);
        $this->assertSame($saved, $page->fresh()->content_json);
        $this->get('/sop-sample')->assertOk()->assertSee('Saved SOP guidance from our team.')
            ->assertSee('My saved illustrative sample heading')->assertSee('12+')->assertSee('assets/services/career-counselling.webp');
    }

    public function test_document_editor_rejects_unsafe_images_and_malformed_samples(): void
    {
        $page = Page::where('slug', 'moi-sample')->firstOrFail();
        $this->actingAs(User::where('role', 'editor')->firstOrFail());
        $content = $page->content_json;
        $content['blocks'][0]['data']['image'] = 'javascript:alert(1)';
        $this->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $content])->assertSessionHasErrors('content');
        $content = $page->content_json;
        $content['blocks'][0]['data']['sample_lines'] = 'not a list';
        $this->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $content])->assertSessionHasErrors('content');
    }
}
