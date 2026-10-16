<?php

namespace Tests\Feature;

use App\Models\Page;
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
}
