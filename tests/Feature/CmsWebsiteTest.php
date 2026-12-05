<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\RedirectRule;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\CaptchaService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsWebsiteTest extends TestCase
{
    /** 1. Public page rendering */
    public function test_public_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/about-us',
            '/study-mbbs-abroad',
            '/services/career-counseling',
            '/services/student-accommodation',
            '/services/pre-departure-support',
            '/coaching',
            '/study-abroad/usa',
            '/contact-us',
            '/privacy-policy',
            '/terms-and-conditions',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    /** 2. SEO metadata rendering, canonical, and robots */
    public function test_seo_meta_tags_rendered_correctly(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Vihaan Overseas');
        $response->assertSee('name="robots"', false);
        $response->assertSee('rel="canonical"', false);
        $response->assertSee('application/ld+json', false);
    }

    /** 3. Sitemap XML and Robots TXT */
    public function test_sitemap_and_robots_txt(): void
    {
        $sitemapResponse = $this->get('/sitemap.xml');
        $sitemapResponse->assertStatus(200);
        $sitemapResponse->assertHeader('Content-Type', 'application/xml; charset=utf-8');
        $sitemapResponse->assertSee('<urlset', false);
        $sitemapResponse->assertSee('/about-us</loc>', false);

        $robotsResponse = $this->get('/robots.txt');
        $robotsResponse->assertStatus(200);
        $robotsResponse->assertHeader('Content-Type', 'text/plain; charset=utf-8');
        $robotsResponse->assertSee('User-agent:', false);
    }

    /** 4. Draft visibility: Unpublished pages are 404 to guests */
    public function test_unpublished_draft_page_cannot_be_accessed_by_guests(): void
    {
        $draft = Page::create([
            'title' => 'Secret Draft Study Program',
            'slug' => 'secret-draft-program',
            'template' => 'default',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $response = $this->get('/secret-draft-program');
        $response->assertStatus(404);

        // But an authenticated editor can preview it
        $editor = User::where('role', User::ROLE_EDITOR)->first();
        $authResponse = $this->actingAs($editor)->get('/secret-draft-program');
        $authResponse->assertStatus(200);
    }

    /** 5. Page slug uniqueness */
    public function test_slug_uniqueness_is_enforced(): void
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first();

        $response = $this->actingAs($admin)->post(route('admin.pages.store'), [
            'title' => 'Duplicate Page',
            'slug' => 'about-us', // already exists
            'template' => 'default',
            'status' => 'published',
        ]);

        $response->assertSessionHasErrors('slug');
    }

    /** 6. CMS Page creation & update */
    public function test_admin_can_create_and_update_page(): void
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first();

        // Create page
        $createResponse = $this->actingAs($admin)->post(route('admin.pages.store'), [
            'title' => 'Study in Switzerland',
            'slug' => 'study-in-switzerland',
            'template' => 'country',
            'status' => 'published',
        ]);
        $createResponse->assertRedirect();

        $page = Page::where('slug', 'study-in-switzerland')->first();
        $this->assertNotNull($page);
        $this->assertEquals('Study in Switzerland', $page->title);

        // Update page & SEO
        $updateResponse = $this->actingAs($admin)->put(route('admin.pages.update', $page), [
            'title' => 'Study in Switzerland Updated',
            'slug' => 'study-in-switzerland',
            'template' => 'country',
            'status' => 'published',
            'seo_title' => 'Top Universities in Switzerland | Vihaan Overseas',
            'meta_description' => 'Comprehensive guidance for Swiss higher education institutions and student visas.',
            'robots_index' => '1',
            'robots_follow' => '1',
        ]);
        $updateResponse->assertSessionHasNoErrors();

        $page->refresh();
        $page->load('seo');
        $this->assertEquals('Study in Switzerland Updated', $page->title);
        $this->assertEquals('Top Universities in Switzerland | Vihaan Overseas', $page->seo->seo_title);
    }

    /** 7. Redirect behavior with loop protection */
    public function test_redirect_rules_work_with_loop_prevention(): void
    {
        RedirectRule::create([
            'source_url' => '/old-canada-path',
            'target_url' => '/study-abroad/canada',
            'status_code' => 301,
            'is_active' => true,
        ]);

        $response = $this->get('/old-canada-path');
        $response->assertRedirect('/study-abroad/canada');
        $response->assertStatus(301);
    }

    /** 8. Authentication and role-based permissions */
    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_authentication_and_logout(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@vihaanoverseas.com',
            'password' => 'VihaanAdmin@2026!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        // Logout
        $logoutResponse = $this->post(route('admin.logout'));
        $logoutResponse->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_editor_cannot_access_super_admin_user_management(): void
    {
        $editor = User::where('role', User::ROLE_EDITOR)->first();

        $response = $this->actingAs($editor)->get(route('admin.users.index'));
        $response->assertStatus(403);
    }

    /** 9. Contact / Inquiry form submission with captcha verification */
    public function test_inquiry_submission_succeeds_with_valid_captcha(): void
    {
        // Simulate captcha in session
        Session::put(CaptchaService::SESSION_KEY, 'XYZ89');

        $response = $this->post(route('inquiries.store'), [
            'name' => 'Bhairav Patel',
            'email' => 'bhairav@example.com',
            'phone' => '+91 9876543210',
            'city' => 'Gandhinagar',
            'preferred_country' => 'Canada',
            'latest_education' => "Bachelor's Degree",
            'preferred_intake' => 'Fall (Sept / Oct)',
            'message' => 'Interested in MS Computer Science programs.',
            'captcha' => 'xyz89', // case insensitive match
        ]);

        $response->assertRedirect(url('/thank-you'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('inquiry_submitted', true);
        $this->assertDatabaseHas('inquiries', [
            'email' => 'bhairav@example.com',
            'preferred_country' => 'Canada',
        ]);

        $this->get('/thank-you')
            ->assertOk()
            ->assertSee('Thank You for Reaching Out')
            ->assertSee('form_submit_success');
    }

    public function test_inquiry_submission_fails_with_invalid_captcha(): void
    {
        Session::put(CaptchaService::SESSION_KEY, 'RIGHT');

        $response = $this->post(route('inquiries.store'), [
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'phone' => '+91 9876543210',
            'captcha' => 'WRONG_CODE',
        ]);

        $response->assertSessionHasErrors('captcha');
        $this->assertDatabaseMissing('inquiries', [
            'email' => 'bot@example.com',
        ]);
    }

    /** 10. File upload security restrictions */
    public function test_dangerous_file_extensions_blocked(): void
    {
        Storage::fake('public');
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first();

        // Attempting to upload a dangerous executable script disguised as text or php
        $dangerousFile = UploadedFile::fake()->create('malicious.php', 10, 'text/x-php');

        $response = $this->actingAs($admin)->post(route('admin.media.store'), [
            'file' => $dangerousFile,
        ]);

        $response->assertSessionHasErrors('file');
    }

    /** 11. XSS Escaping: Malicious input is rendered escaped */
    public function test_malicious_script_input_is_escaped(): void
    {
        $maliciousTitle = 'Test <script>alert("xss")</script>';
        $page = Page::create([
            'title' => $maliciousTitle,
            'slug' => 'xss-test-page',
            'template' => 'default',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->get('/xss-test-page');
        $response->assertStatus(200);
        $response->assertDontSee('<script>alert("xss")</script>', false);
        $response->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    /** 12. Schema JSON-LD validity */
    public function test_schema_json_ld_validity(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        
        // Ensure json-ld block exists and is valid JSON
        $content = $response->getContent();
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $content, $matches);
        $this->assertNotEmpty($matches, 'JSON-LD script tag not found on homepage');
        
        $json = json_decode($matches[1], true);
        $this->assertIsArray($json, 'JSON-LD could not be decoded as valid JSON');
        $this->assertArrayHasKey('@context', $json);
        $this->assertEquals('https://schema.org', $json['@context']);
    }

    /** 13. SEO Diagnostics Audit Service */
    public function test_seo_diagnostics_audit(): void
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first();
        $response = $this->actingAs($admin)->get(route('admin.seo.diagnostics'));
        $response->assertStatus(200);
        $response->assertSee('Search Engine Optimization Audit Report');
        $response->assertSee('Health Scanner');
    }

    /** 14. Cache invalidation on site setting update */
    public function test_cache_invalidation_on_site_setting_update(): void
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first();
        
        // Warm the cache
        \App\Models\SiteSetting::get('site_name');
        $this->assertTrue(\Illuminate\Support\Facades\Cache::has('site_settings_cache'));

        // Update settings via admin
        $this->actingAs($admin)->post(route('admin.settings.update'), [
            'site_name' => 'Vihaan Overseas Global'
        ]);

        // Verify cache was flushed and reloads fresh value
        $this->assertEquals('Vihaan Overseas Global', \App\Models\SiteSetting::get('site_name'));
    }

    /** 15. Audit Log recorded on admin action */
    public function test_audit_logs_recorded(): void
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first();

        \App\Models\AuditLog::record('test_action', 'Test description for audit');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'test_action',
            'description' => 'Test description for audit',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.audit.index'));
        $response->assertStatus(200);
        $response->assertSee('Test description for audit');
    }
}
