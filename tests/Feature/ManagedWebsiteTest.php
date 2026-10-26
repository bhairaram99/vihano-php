<?php

namespace Tests\Feature;

use App\Models\{NavigationMenu, NavigationMenuItem, Page, SiteSetting, User};
use Database\Seeders\WebsiteContentSeeder;
use Tests\TestCase;

class ManagedWebsiteTest extends TestCase
{
    public function test_page_settings_editor_opens_and_preserves_schema_and_content_when_saved(): void
    {
        $page = Page::where('slug', 'about-us')->firstOrFail();
        $content = $page->content_json;
        $schema = ['@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'About Vihaan'];
        $this->actingAs(User::where('role', 'editor')->firstOrFail());

        $this->get(route('admin.pages.edit', $page))->assertOk()
            ->assertSee('Edit Website Content')
            ->assertSee('&quot;@context&quot;: &quot;https://schema.org&quot;', false)
            ->assertSee(route('admin.pages.content.edit', $page));
        $this->from(route('admin.pages.edit', $page))->put(route('admin.pages.update', $page), [
            'title' => $page->title, 'slug' => $page->slug, 'template' => $page->template,
            'status' => $page->status, 'seo_title' => 'Vihaan: "Your future"',
            'meta_description' => "Your study plans.\nYour next chapter's beginning.",
            'robots_index' => '1', 'robots_follow' => '1', 'sitemap_include' => '1',
            'json_ld_schema' => json_encode($schema),
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.pages.edit', $page));

        $page->refresh()->load('seo');
        $this->assertSame($content, $page->content_json);
        $this->assertSame($schema, $page->seo->json_ld_schema);
        $this->get(route('admin.pages.edit', $page))->assertOk();
        $this->get(route('admin.pages.edit', Page::where('slug', 'home')->firstOrFail()))->assertOk();
    }

    public function test_every_requested_page_renders_from_database_content(): void
    {
        $definition = require database_path('content/website.php');
        foreach ($definition['pages'] as $slug => $data) {
            if (str_starts_with($slug, 'coaching/online')) {
                $this->get('/'.$slug)->assertRedirect('https://coaching.vihaaneducation.com/');
                continue;
            }
            $this->get($slug === 'home' ? '/' : '/'.$slug)->assertOk();
            $this->assertDatabaseHas('pages', ['slug' => $slug, 'template' => 'managed']);
        }
        $this->get('/about-us')->assertSee('Dipalkumar Chavelikar')->assertSee('assets/About/Dipalkumar-Chavelikar.png');
    }

    public function test_content_edit_changes_public_page_and_creates_a_revision(): void
    {
        $page = Page::where('slug', 'about-us')->firstOrFail();
        $before = $page->content_json;
        $content = $before;
        $content['blocks'][0]['data']['title'] = 'A new headline saved through the CMS';
        $this->actingAs(User::where('role', 'editor')->firstOrFail())
            ->put(route('admin.pages.content.update', $page), ['mode' => 'fields', 'content' => $content])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->get('/about-us')->assertSee('A new headline saved through the CMS');
        $this->assertEquals($before, $page->revisions()->latest('id')->first()->snapshot['page']['content_json']);
        $this->get(route('admin.pages.content.edit', $page))->assertOk()->assertSee('Visual fields');
    }

    public function test_json_editor_validates_content_and_section_visibility(): void
    {
        $page = Page::where('slug', 'about-us')->firstOrFail();
        $content = $page->content_json;
        $content['blocks'][6]['enabled'] = false;
        $this->actingAs(User::where('role', 'editor')->firstOrFail());
        $this->put(route('admin.pages.content.update', $page), ['mode' => 'json', 'content_raw' => json_encode($content)])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->get('/about-us')->assertDontSee('Meet the Founder');
        $content['blocks'][0]['type'] = '../../layouts/admin';
        $this->put(route('admin.pages.content.update', $page), ['mode' => 'json', 'content_raw' => json_encode($content)])
            ->assertSessionHasErrors('content.blocks.0.type');
        $this->put(route('admin.pages.content.update', $page), ['mode' => 'json', 'content_raw' => '{invalid'])
            ->assertSessionHasErrors('content_raw');
    }

    public function test_navigation_and_settings_updates_reach_the_public_header(): void
    {
        $admin = User::where('role', 'super_admin')->firstOrFail();
        $menu = NavigationMenu::where('location', 'header_main')->firstOrFail();
        $item = $menu->allItems()->where('url', '/about-us')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.menus.items.update', $item), [
            'title' => 'Our Story', 'url' => '/about-us', 'target' => '_self', 'sort_order' => 1, 'is_active' => 1,
        ])->assertSessionHasNoErrors();
        $this->post(route('admin.settings.update'), ['contact_phone_2' => '+91 1234567890'])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Our Story')->assertSee('+91 1234567890');
        $this->get(route('admin.menus.edit', $menu))->assertOk()->assertSee('Parent group');
        $this->get(route('admin.settings.index'))->assertOk();
    }

    public function test_menu_rejects_cycles_cross_menu_parents_and_script_urls(): void
    {
        $menu = NavigationMenu::where('location', 'header_main')->firstOrFail();
        $item = $menu->allItems()->where('url', '/coaching')->firstOrFail();
        $this->actingAs(User::where('role', 'super_admin')->firstOrFail());
        $input = ['title' => 'Coaching', 'url' => '/coaching', 'target' => '_self', 'sort_order' => 3, 'is_active' => 1];
        $this->put(route('admin.menus.items.update', $item), $input + ['parent_id' => $item->id])->assertSessionHasErrors('parent_id');
        $other = NavigationMenuItem::where('menu_id', '!=', $menu->id)->firstOrFail();
        $this->put(route('admin.menus.items.update', $item), $input + ['parent_id' => $other->id])->assertSessionHasErrors('parent_id');
        $input['url'] = 'javascript:alert(1)';
        $this->put(route('admin.menus.items.update', $item), $input)->assertSessionHasErrors('url');
    }

    public function test_content_permissions_search_and_publication_rules(): void
    {
        $page = Page::where('slug', 'about-us')->firstOrFail();
        $this->get(route('admin.pages.content.edit', $page))->assertRedirect(route('admin.login'));
        $this->actingAs(User::where('role', 'seo_manager')->firstOrFail())
            ->get(route('admin.pages.content.edit', $page))->assertForbidden();
        $this->get('/search?q=IELTS')->assertOk()->assertSee('Online IELTS Classes');
        $page->update(['status' => 'draft']);
        $this->get('/about-us')->assertNotFound();
        $this->get('/search?q=About')->assertDontSee('href="'.$page->getUrl().'"', false);
        Page::where('slug', 'home')->update(['status' => 'draft']);
        $this->get('/')->assertNotFound();
    }

    public function test_setup_is_repeatable_and_preserves_edits_accounts_and_settings(): void
    {
        $page = Page::where('slug', 'about-us')->firstOrFail();
        $content = $page->content_json;
        $content['blocks'][0]['data']['title'] = 'Preserve this edit';
        $page->update(['content_json' => $content]);
        SiteSetting::set('contact_phone_1', '9876543210');
        $users = User::pluck('password', 'id')->all();
        $counts = [Page::count(), NavigationMenuItem::count()];
        $this->seed(WebsiteContentSeeder::class);
        $this->seed(WebsiteContentSeeder::class);
        $this->assertSame($counts, [Page::count(), NavigationMenuItem::count()]);
        $this->assertSame($users, User::pluck('password', 'id')->all());
        $this->assertSame('Preserve this edit', $page->fresh()->content_json['blocks'][0]['data']['title']);
        $this->assertSame('9876543210', SiteSetting::get('contact_phone_1'));
    }

    public function test_nested_page_slugs_survive_an_admin_update(): void
    {
        $page = Page::where('slug', 'coaching/online/ielts')->firstOrFail();
        $this->actingAs(User::where('role', 'editor')->firstOrFail())->put(route('admin.pages.update', $page), [
            'title' => $page->title, 'slug' => $page->slug, 'template' => 'managed', 'status' => 'published',
        ])->assertSessionHasNoErrors();
        $this->assertSame('coaching/online/ielts', $page->fresh()->slug);
        $this->get('/coaching/online/ielts')->assertRedirect('https://coaching.vihaaneducation.com/');
        $this->post(route('admin.pages.store'), [
            'title' => 'Duplicate programme', 'slug' => 'Coaching/Online/IELTS', 'template' => 'managed', 'status' => 'draft',
        ])->assertSessionHasErrors('slug');
    }
}
